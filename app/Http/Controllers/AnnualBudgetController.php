<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AnnualBudgetController extends Controller
{
    public function proposedAnnualBudgetSalariesCreate(Request $request)
    {

        //         $query  = DB::select("
        //         select students_enrollment.student_id,students_enrollment.student_name,students_pictures.pic,current_address from students_enrollment
        // join students_pictures on students_pictures.student_id = students_enrollment.student_id
        // where current_address like '%rangi%' and status = 'Active' and transport_id = 44
        //         ");

        //         return view('test.test', compact('query'));
        try {
            $pab_no = DB::table('proposed_annual_budget')->select('*')->get();

            $pabs_fetch = DB::table('proposed_annual_budget_salaries')->where('status', 'Active')
                ->orderBy('id', 'asc')
                ->get();

            $pabs_no = DB::table('proposed_annual_budget_salaries')->max('id');

            if ($pabs_no == null) {
                $pabs_no = 1;
            } else {
                $pabs_no = $pabs_no + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('emp_payroll_information')->select('*')->get();
            // $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('salary_status', 'Active')->where('type', 'Fulltime')->get();

            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899, 10012, 1005713])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();
                $department = DB::table('acc_department')->select('*')->get();

                $pabs = DB::table('proposed_annual_budget_salaries')->where('status', 'Active')->orderby('department_code', 'asc')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();
                $department = DB::table('acc_department')->whereIn('department_code', $get_emp_department)->select('*')->get();

                $pabs = DB::table('proposed_annual_budget_salaries as a')
                    ->where('a.status', 'Active')
                    ->when(!empty($get_emp_department) && empty($get_emp_institute), function ($query) use ($get_emp_department) {
                        $query->whereIn('a.department_code', $get_emp_department);
                    })
                    ->when(!empty($get_emp_institute) && empty($get_emp_department), function ($query) use ($get_emp_institute) {
                        $query->whereIn('a.institute_code', $get_emp_institute);
                    })
                    ->when(!empty($get_emp_institute) && !empty($get_emp_department), function ($query) use ($get_emp_institute, $get_emp_department) {
                        $query->where(function ($q) use ($get_emp_institute, $get_emp_department) {
                            $q->where(function ($sub) use ($get_emp_institute, $get_emp_department) {
                                $sub->whereIn('a.department_code', $get_emp_department)
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_institute) {
                                $sub->whereNull('a.department_code')
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_department) {
                                $sub->whereNull('a.institute_code')
                                    ->whereIn('a.department_code', $get_emp_department);
                            });
                        });
                    })
                    ->orderBy('a.department_code', 'asc')
                    ->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->where('budget_group_acc_code', 'HUBGGA0002')->select('*')->get();
            $years = DB::table('acc_financial_year')
                ->where('status', 'Active')
                ->orderBy('id', 'desc')
                ->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_salaries.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'pab_no',
                    'pabs_fetch',
                    'pabs_no',
                    'pabs',
                    'employees',
                    'designations',
                    'payrolls',
                    'items',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetSalariesFetchData($id)
    {
        $employees = DB::table('employees')->where('emp_status', 'Active')->get();
        $$departments = DB::table('acc_department')->get();

        $pabs = DB::table('proposed_annual_budget_salaries')->find($id);

        if (!$pabs) {
            return response()->json(['data' => []]);
        }

        $items = DB::table('proposed_annual_budget_salaries_items as p')
            ->join('emp_designation as d', 'd.designation_id', '=', 'p.designation_id')
            ->join('employees as e', 'e.emp_id', '=', 'p.emp_id')
            ->where('p.pabs_id', $pabs->id)
            ->orderBy('p.id', 'asc')
            ->select('p.*', 'e.type', 'd.designation_id', 'd.designation') // Add more fields from employee if needed
            ->get();

        // dd($department);

        $data = [];

        foreach ($items as $item) {

            $matchedDepartment = $departments->first(function ($dept) use ($item) {
                return $dept->old_department_id1 == $item->department_id ||
                    $dept->old_department_id2 == $item->department_id ||
                    $dept->old_department_id3 == $item->department_id ||
                    $dept->old_department_id4 == $item->department_id ||
                    $dept->old_department_id5 == $item->department_id ||
                    $dept->old_department_id6 == $item->department_id ||
                    $dept->old_department_id7 == $item->department_id ||
                    $dept->old_department_id8 == $item->department_id ||
                    $dept->old_department_id9 == $item->department_id;
            });

            $departmentName = $matchedDepartment ? $matchedDepartment->department_name : null;

            $data[] = [
                'type' => $item->type ?? '',
                'emp_code' => $item->emp_id ?? '',
                'emp_name' => $item->emp_name ?? '',
                'grade' => $item->grade ?? '',
                'designation_id' => $item->designation_id ?? '',
                'designation' => $item->designation ?? '',
                'department_id' => $item->department_id ?? '',
                'gross_salary' => $item->gross_salary ?? '',
                'increment_rate' => $item->increment_rate ?? '',
                'increment' => $item->increment ?? '',
                'gross_after_increment' => $item->gross_after_increment ?? '',
                'annual_gross_salary' => $item->annual_gross_salary ?? '',
                'remark' => $item->remark ?? '',
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function proposedAnnualBudgetSalariesEdit($id)
    {
        try {
            $department = DB::table('acc_department')->select('*')->get();

            $desig = DB::table('designations_all')->get();

            $pabs = DB::table('proposed_annual_budget_salaries')->where('status', 'Active')->orderby('department_code', 'asc')->get();

            $pabsi = DB::table('proposed_annual_budget_salaries_items')->where('pabs_id', $id)->where('status', 'Active')->get();
        } catch (Exception $e) {
            return response()->json('exception/error');
        }

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_salaries.edit',
            compact(
                'department',
                'desig',
                'pabs',
                'pabsi',
            )
        );
    }

    public function proposedAnnualBudgetSalariesUpdate(Request $request, $pabs_id)
    {
        // dd($request->all());
        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['pabs_id'])) {

                    if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {

                        // Fetch the updated row
                        $updatedItem = DB::table('proposed_annual_budget_salaries_items')
                            ->where('id', $item['pabs_id'])
                            ->first();

                        // Insert into the draft table
                        if ($updatedItem) {
                            $maxId = DB::table('proposed_annual_budget_salaries_items_proposed')->max('id');
                            $nextId = $maxId ? $maxId + 1 : 1; // Start from 1 if table is empty
                            $insertData = (array) $updatedItem;
                            $insertData['id'] = $nextId; // Assign new ID
                            $insertData['created_at'] = now();
                            $insertData['created_by'] = auth()->user()->emp_id;

                            DB::table('proposed_annual_budget_salaries_items_proposed')->insert($insertData);
                        }
                    }


                    DB::table('proposed_annual_budget_salaries_items')
                        ->where('id', $item['pabs_id'])
                        ->update([
                            'increment_rate' => $item['increment_rate'],
                            'total_increment' => $item['total_increment'],
                            'after_increment' => $item['after_increment'],
                            'annual_gross_salary' => $item['annual_gross_salary'],
                            'remarks' => $item['remarks'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget Salaries Updated'
        ]);
    }

    public function proposedAnnualBudgetSalariedStore(Request $request)
    {
        $pabs_no = DB::table('proposed_annual_budget_salaries')->max('id');

        if ($pabs_no == null) {
            $pabs_no = 1;
        } else {
            $pabs_no = $pabs_no + 1;
        }

        $rules = [
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The company field is required.',
            'institute_code.required' => 'The company field is required.',
            'budget_type.required' => 'The project field is required.',
            'budget_group_acc.required' => 'The items field is required.',
        ];

        // $validator = Validator::make($request->all(), $rules, $messages);

        // if ($validator->fails()) {

        //     return redirect()
        //         ->back()
        //         ->withInput()
        //         ->withErrors($validator);
        // }

        $check_duplicate = DB::table('proposed_annual_budget_salaries')
            ->where('budget_year', $request->budget_year)
            ->where('company_code', $request->company_code)
            ->where(function ($query) use ($request) {
                $query->where('institute_code', $request->institute_code);
                if (isset($request->department_code)) {
                    $query->where('department_code', $request->department_code);
                }
            })
            ->exists(); // better than count() > 0

        // dd($check_duplicate);

        // ->where('budget_type', $request->budget_type)
        // ->where('budget_group_acc', $request->budget_group_acc)

        if ($check_duplicate == true) {

            // return redirect()->route('proposedannualbudgetsalaries-create')->with('error', 'PABS Already exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
            return response()->json([
                'status' => 'error',
                'message' => 'Already Exists'
            ]);
        } else {

            $pab_id = DB::table('proposed_annual_budget_salaries')->insertGetId([
                // 'pabs_no' => $pabs_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                // 'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('proposed_annual_budget_salaries_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                if (isset($request->department_code)) {
                    $depart = $request->department_code;
                } else {
                    $depart = null;
                }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['emp_id'])) {

                    DB::table('proposed_annual_budget_salaries_items')->insert([
                        'id' => $new_id,
                        'pabs_id' => $pab_id,
                        'emp_id' => $item['emp_id'],
                        'emp_name' => $item['emp_name'],
                        'grade' => $item['grade'],
                        'designation_id' => $item['designation_id'],
                        'gross_salary' => $item['gross_salary'],
                        'actual_gross_salary' => $item['actual_gross_salary'],
                        'increment_rate' => $item['increment_rate'],
                        'total_increment' => $item['total_increment'],
                        'after_increment' => $item['after_increment'],
                        'annual_gross_salary' => $item['annual_gross_salary'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Proposed Annual Budget Salaries Items Created'
            ]);

            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }

    public function proposedAnnualBudgetSalariesFetch(Request $request)
    {
        $fetch = DB::table('employees')->where('institute_id', $request->institute_id)->get();
    }

    public function proposedAnnualBudgetSalariesInner(Request $request, $id)
    {
        $pabs_inner = DB::table('proposed_annual_budget_salaries_items')
            ->where('pabs_id', $id)
            ->orderBy('id', 'DESC')
            ->get();

        return view("accounts.finance.annual_budget.proposed_annual_budget_salaries.inner")->with(['pabs_inner' => $pabs_inner]);
    }

    public function proposedAnnualBudgetSalariesPdf($id)
    {
        $pabs = DB::table('proposed_annual_budget_salaries as pabs')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabs.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabs.institute_code')
            ->select('pabs.*', 'pabs.id as id', 'ac.company_name', 'ai.institute_name')
            ->where('pabs.id', $id)
            ->get();
        // $items = DB::table('proposed_annual_budget_salaries_items as pabsi')
        // ->join('employees as emp', 'emp.emp_id', '=', 'pabsi.emp_id')
        // ->get();
        $pabs = DB::select("SELECT
            (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
            (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
            (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
            (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
            (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
            (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
            (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,
            company_code,pabs_no,budget_year,department_code,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code,budget_item,id
            FROM proposed_annual_budget_salaries a
        WHERE id='" . $id . "'
            ORDER BY id asc");

        $data = [
            'pabs' => $pabs
        ];

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_salaries.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->Stream('proposed_annual_budget_salaries.pdf');

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_salaries.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(755, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget.pdf');
    }






    //Proposed Annual Budget For Existing Students

    public function proposedAnnualBudgetExistStudentCreate(Request $request)
    {
        try {
            $pabes_list = DB::table('annual_budget_of_ext_std_items')->where('status', 'Active')->get();

            $pabes_no = DB::table('annual_budget_of_ext_std')->max('id');

            if ($pabes_no == null) {
                $pabes_no = 1;
            } else {
                $pabes_no = $pabes_no + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $faculties = DB::table('acc_faculties')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
            $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();

                $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->get();
                $department = DB::table('acc_department')->select('*')->get();
            } else {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();
                $pabes = DB::table('annual_budget_of_ext_std')->whereIn('institute_code', $get_emp_institute)->where('status', 'Active')->get();
                $department = DB::table('acc_department')->whereIn('department_code', $get_emp_department)->select('*')->get();
            }

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_exist_students.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'employees',
                    'designations',
                    'payrolls',
                    'items',
                    'pabes_no',
                    'pabes_list',
                    'pabes',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetExistStudentSubmit($id)
    {
        $pabes = DB::table('annual_budget_of_ext_std')->where('id', $id)->update(['edit_status' => 'false']);
        return back()->with('message', 'Existing Student Budget Submitted Successfully.');
    }

    public function proposedAnnualBudgetExistStudentEdit($id, $institute_code)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->where('id', $id)->orderby('department_code', 'asc')->first();

        $institute = DB::table('acc_institute')->where('institute_code', $pabes->institute_code)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institute->old_id)->first();

        $pabesi = DB::table('annual_budget_of_ext_std_items')->where('pabes_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_exist_students.edit',
            compact(
                'department',
                'pabes',
                'pabesi',
                'design',
                'institute',
                'institute_code',
            )
        );
    }

    public function proposedAnnualBudgetExistStudentUpdate(Request $request, $pabes_id)
    {
        $table_id = DB::table('annual_budget_of_ext_std_items')->max('id');
        $new_id = $table_id + 1;
        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['is_new_admission'])) {
                    $is_new_admission = 1;
                } else {
                    $is_new_admission = 0;
                }
                if (isset($item['pabes_id'])) {
                    DB::table('annual_budget_of_ext_std_items')
                        ->where('id', $item['pabes_id'])
                        ->update([
                            'program' => $item['program'],
                            'semester' => $item['semester'],
                            'degree_duration_year' => $item['degree_duration_year'],
                            'class_offer_type' => $item['class_offer_type'],
                            'fee_fall' => $item['fee_fall'],
                            'fee_spring' => $item['fee_spring'],
                            'exist_std_fall' => $item['exist_std_fall'],
                            'exist_std_spring' => $item['exist_std_spring'],
                            'total_fee_fall' => $item['total_fee_fall'],
                            'total_fee_spring' => $item['total_fee_spring'],
                            'total' => $item['total'],
                            'institute_code' => $item['institute_code'],
                            'is_new_admission' => $is_new_admission,
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {
                    DB::table('annual_budget_of_ext_std_items')->insert([
                        'id' => $new_id,
                        'pabes_id' => $request->parent_id,
                        'program' => $item['program'],
                        'semester' => $item['semester'],
                        'degree_duration_year' => $item['degree_duration_year'],
                        'class_offer_type' => $item['class_offer_type'],
                        'fee_fall' => $item['fee_fall'],
                        'fee_spring' => $item['fee_spring'],
                        'exist_std_fall' => $item['exist_std_fall'],
                        'exist_std_spring' => $item['exist_std_spring'],
                        'total_fee_fall' => $item['total_fee_fall'],
                        'total_fee_spring' => $item['total_fee_spring'],
                        'total' => $item['total'],
                        'institute_code' => $item['institute_code'],
                        'is_new_admission' => $is_new_admission,
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget Of Existing Students & New Admission Updated'
        ]);
    }

    public function proposedAnnualBudgetExistStudentDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('annual_budget_of_ext_std_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'Annual Budget Of Exist Students Deleted Successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }


    public function proposedAnnualBudgetVacantGetStudents(Request $request)
    {
        $selectedinstituteCode = $request->input('institute_code');
        $selectedbudgetyear_code = $request->input('budgetyear_code');

        $get_budgetyear = DB::table('acc_financialyear_month_range as fymr')
            ->join('acc_financial_year as fy', 'fymr.financial_year_code', '=', 'fy.financial_year_code')
            ->select('fy.financial_year_code')
            ->where('fy.financial_year', $selectedbudgetyear_code)
            ->first();

        $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
        $students = DB::select("
         select program_id,
         program,
         semester_id,
         semester,
         program_short_name,
         class_offer_type,
         class_code_id,
         count(decode(status,'Active',1,null)) active
         from students_enrollment_report a
         where status='Active' and faculty_id='" . $facultyOld . "' and project_id='" . $projectOld . "' and class_status='Running'
         group by program_id,program,semester_id,semester,program_short_name,class_offer_type,class_code_id
         order by program_id,semester_id desc");

        $rowsHtml = '';
        $currentYear = date('Y');
        $startYear = $currentYear;
        $endYear = $currentYear + 1;
        $startDate = "$startYear-07-01";
        $endDate = "$endYear-06-30";
        $grandTotalFall = 0;
        $grandTotalSpring = 0;
        $grandTotal = 0;
        $grandTotal_stds = 0;
        foreach ($students as $index => $student) {

            $degree_duration_yeart = DB::table('programs')->where('program_id', $student->program_id)->first();

            // GET AMOUNT
            // $studentWithMaxDrSum = DB::table('student_ledger as sl')
            // ->join('students_enrollment_report as ser', 'sl.student_id', '=', 'ser.student_id')
            // ->select('sl.student_id', DB::raw('SUM(sl.dr) as total_dr_sum'))
            // ->where('ser.class_code_id',$student->class_code_id)
            // ->whereBetween(DB::raw('TO_DATE(sl.transaction_date)'), [$get_budgetyear->month_range_from, $get_budgetyear->month_range_to])
            // ->groupBy('sl.student_id')
            // ->orderBy('total_dr_sum', 'desc')
            // ->first();

            $std_semester_n = $student->semester_id + 1;
            $std_semester_n_2 = $std_semester_n + 1;

            $semester_get = DB::table('semesters')->where('semester_id', $std_semester_n)->first();

            $studentWithMaxDrSum_2 = DB::select("
            SELECT SUM(sl.amount) as total_dr_sum
            FROM class_code_semester_fee sl
            WHERE sl.class_code_id = '" . $student->class_code_id . "' and sl.semester_id= '" . $std_semester_n_2 . "'");
            $studentWithMaxDrSum = DB::select("
            SELECT SUM(sl.amount) as total_dr_sum
            FROM class_code_semester_fee sl
            WHERE sl.class_code_id = '" . $student->class_code_id . "' and sl.semester_id= '" . $std_semester_n . "'");

            $tuiton_fee_1 = DB::select("
            SELECT max(sl.per_crhr_fee) as per_crhr_fee,max(sl.per_paper_fee) as per_paper_fee
            FROM students_enrollment sl
            WHERE sl.class_code_id = '" . $student->class_code_id . "'");

            $total_stds_count = DB::select("select count(*) as total_stds from students_enrollment_report where class_code_id='" . $student->class_code_id . "' and status='Active'");
            if (!empty($tuiton_fee_1[0]->per_crhr_fee) && $tuiton_fee_1[0]->per_crhr_fee != 0) {
                $tuition_fee = $tuiton_fee_1[0]->per_crhr_fee * 18 * $total_stds_count[0]->total_stds;
            } else {
                if (isset($tuiton_fee_1[0]->per_paper_fee)) {
                    $tuition_fee = $tuiton_fee_1[0]->per_paper_fee * 8 * $total_stds_count[0]->total_stds;
                } else {
                    $tuition_fee = 0;
                }
            }

            // $budget_fee=round($studentWithMaxDrSum[0]->total_dr_sum+$tuition_fee/$total_stds_count[0]->total_stds);
            if (isset($studentWithMaxDrSum_2[0]->total_dr_sum)) {
                $budget_fee_2 = round($studentWithMaxDrSum_2[0]->total_dr_sum + $tuition_fee / $total_stds_count[0]->total_stds);
            } else {
                $budget_fee_2 = 0;
            }

            if (isset($studentWithMaxDrSum[0]->total_dr_sum)) {
                $budget_fee = round($studentWithMaxDrSum[0]->total_dr_sum + $tuition_fee / $total_stds_count[0]->total_stds);
            } else {
                $budget_fee = 0;
            }


            //   if ($index==2) {
            //     dd($tuition_fee,$tuiton_fee_1,$budget_fee_2,$total_budget_fee_2,$student->semester_id,$std_semester_n,$student->class_code_id,$studentWithMaxDrSum_2);
            //   }

            // GET AMOUNT
            if ($budget_fee != 0 && $budget_fee_2 != 0) {

                $total_budget_fee = round($total_stds_count[0]->total_stds * $budget_fee);
                $total_budget_fee_2 = round($total_stds_count[0]->total_stds * $budget_fee_2);
                $grand_total_budget_fee = $total_budget_fee + $total_budget_fee_2;


                $grandTotal_stds += $total_stds_count[0]->total_stds;
                $grandTotalFall += $total_budget_fee;
                $grandTotalSpring += $total_budget_fee_2;
                $grandTotal += $total_budget_fee + $total_budget_fee_2;

                $rowsHtml .= "<tr data-id=\"{$index}\">
                 <td style=\"text-align:center;padding: 18px;\"><input type=\"checkbox\" class=\"deleteRowbyCheckbox\"></td>
                 <td>
                 <input style=\"width:500px !important\" type=\"text\" class=\"form-control w-auto program\" id=\"program\" name=\"items[{$index}][program_id]\" value=\"{$student->program}\" readonly>
                 <input type=\"hidden\" class=\"form-control w-auto program\" id=\"program\" name=\"items[{$index}][program]\" value=\"{$student->program_id}\">
                </td>
                 <td><input type=\"text\" class=\"form-control w-auto semester\" id=\"semester\" name=\"items[{$index}][semester]\" value=\"{$semester_get->semester_name}\" readonly></td>
                 <td><input type=\"number\" class=\"form-control w-auto degree_duration_year\" id=\"degree_duration_year\" name=\"items[{$index}][degree_duration_year]\" value=\"{$degree_duration_yeart->duration_in_years}\" readonly></td>
                 <td><input type=\"text\" class=\"form-control w-auto class_offer_type\" id=\"class_offer_type\" name=\"items[{$index}][class_offer_type]\" value=\"{$student->class_offer_type}\" readonly></td>
                 <td><input type=\"number\" class=\"form-control w-auto fee_fall fall_calcualtion\" id=\"fee_fall_{$index}\" value=\"{$budget_fee}\" name=\"items[{$index}][fee_fall]\" data-id=\"{$index}\" data-amount=\"{$budget_fee}\"></td>
                 <td><input type=\"number\" class=\"form-control w-auto fee_spring spring_calcualtion\" id=\"fee_spring_{$index}\" value=\"{$budget_fee_2}\" name=\"items[{$index}][fee_spring]\" data-id=\"{$index}\" data-amount=\"{$budget_fee_2}\"></td>
                 <td><input type=\"number\" class=\"form-control w-auto exist_std_fall fall_calcualtion\" id=\"exist_std_fall_{$index}\" value=\"{$total_stds_count[0]->total_stds}\" name=\"items[{$index}][exist_std_fall]\" data-id=\"{$index}\" data-amount=\"50\"></td>
                 <td><input type=\"number\" class=\"form-control w-auto exist_std_spring spring_calcualtion\" id=\"exist_std_spring_{$index}\" value=\"{$total_stds_count[0]->total_stds}\" name=\"items[{$index}][exist_std_spring]\" data-id=\"{$index}\" data-amount=\"50\"></td>
                 <td><input type=\"number\" class=\"form-control w-auto total_fee_fall\" id=\"total_fee_fall_{$index}\" value=\"{$total_budget_fee}\" name=\"items[{$index}][total_fee_fall]\" readonly></td>
                 <td><input type=\"number\" class=\"form-control w-auto total_fee_spring\" id=\"total_fee_spring_{$index}\" value=\"{$total_budget_fee_2}\" name=\"items[{$index}][total_fee_spring]\" readonly></td>
                 <td><input type=\"number\" class=\"form-control w-auto total\" name=\"items[{$index}][total]\" id=\"grand_total_fee_{$index}\" value=\"{$grand_total_budget_fee}\" readonly></td>
                 <input type=\"hidden\" class=\"form-control w-auto active\" id=\"active\" name=\"items[{$index}][active]\" value=\"{$student->active}\" readonly>
                 <input type=\"hidden\" class=\"form-control w-auto institute_code\" id=\"institute_code\" name=\"items[{$index}][institute_code]\" value=\"{$selectedinstituteCode}\" readonly>
             </tr>";
            }
        }

        return response()->json(['html' => $rowsHtml, 'grandTotal_stds' => $grandTotal_stds, 'grandTotalSpring' => $grandTotalSpring, 'grandTotalFall' => $grandTotalFall, 'grandTotal' => $grandTotal]);
    }

    public function appendrow_forfeenewadmission(Request $request)
    {
        $institute_id = $request->institute_id;
        $last_serial = $request->last_serial + 1;
        $add = '';
        $institute = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->orderby('department_code', 'asc')->first();
        $institutes_id = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->first();
        //dd($institute_old_id);

        //$new_admission_programs = DB::table('programs')->get();
        // $new_admission_programs = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->get();
        $new_admission_programs = DB::table('programs')
            ->where('faculty_id', $facultyOld)
            ->select('program_name', 'program_id')
            ->get();

        // $std_semester_list = DB::select("select semester_name,semester_id from semesters order by semester_id asc");

        $new_admission_programs_dropdown = '';
        // $semester_list_dropdown = '';

        foreach ($new_admission_programs as $key => $item) {
            $new_admission_programs_dropdown .= '<option value="' . $item->program_id . '">&nbsp;' . $item->program_name . '</option>';
        }

        $add .= '<tr data-id="' . $last_serial . '">';
        $add .= '<td style="text-align:center;padding: 18px;">';
        $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][program]" class="form-control w-auto program select2" id="program' . $last_serial . '" autocomplete="off">' . $new_admission_programs_dropdown . '</select>';
        $add .= '<br>'; // This adds a line break after the select box
        $add .= ' <input type="checkbox" class="custom-checkbox ml-lg-1" value="1" name="items[' . $last_serial . '][is_new_admission]" id="is_new_admission_' . $last_serial . '">';
        $add .= '<label for="is_new_admission_' . $last_serial . '" class="font-bold ml-lg-2 mt-lg-2"> New Admission</label>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][semester]" class="form-control w-auto semester select2" id="semester' . $last_serial . '" autocomplete="off"></select>';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="number" name="items[' . $last_serial . '][degree_duration_year]" class="form-control w-auto degree_duration_year" id="degree_duration_year' . $last_serial . '">';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="text" name="items[' . $last_serial . '][class_offer_type]" class="form-control w-auto class_offer_type" id=\"class_offer_type\">';
        $add .= '</td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_fall fall_calcualtion" id="fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][fee_fall]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_spring spring_calcualtion" id="fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][fee_spring]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_fall fall_calcualtion" id="exist_std_fall_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_fall]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_spring spring_calcualtion" id="exist_std_spring_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_spring]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_fall" id="total_fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_fall]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_spring" id="total_fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_spring]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total" name="items[' . $last_serial . '][total]" id="grand_total_fee_' . $last_serial . '" readonly></td>';
        $add .= '<input type="hidden" class="form-control w-auto active" id="active" name="items[' . $last_serial . '][active]" readonly>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add
        ]);
    }

    public function editappendrow_forfeenewadmission(Request $request)
    {
        // dd($institute_code);
        $institute_code = $request->institute_code;
        $last_serial = $request->last_serial + 1;
        $add = '';
        $institute = DB::table('acc_institute')->where('institute_code', $institute_code)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        // $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->orderby('department_code', 'asc')->first();
        $institutes_id = DB::table('acc_institute')->where('institute_code', $institute_code)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->first();

        //$new_admission_programs = DB::table('programs')->get();
        // $new_admission_programs = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->get();
        $new_admission_programs = DB::table('programs')
            ->where('faculty_id', $facultyOld)
            ->select('program_name', 'program_id')
            ->get();

        $std_semester_list = DB::select("select semester_name,semester_id from semesters order by semester_id asc");

        // $semester_list_dropdown = '';
        $new_admission_programs_dropdown = '';

        foreach ($new_admission_programs as $key => $item) {
            $new_admission_programs_dropdown .= '<option value="' . $item->program_id . '">&nbsp;' . $item->program_name . '</option>';
        }

        // foreach ($std_semester_list as $key => $item) {
        //     $semester_list_dropdown .= '<option value="' . $item->semester_name . '">&nbsp;' . $item->semester_name . '</option>';
        // }

        $add .= '<tr data-id="' . $last_serial . '">';
        $add .= '<td style="text-align:center;padding: 18px;">';
        $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][program]" class="form-control w-auto program" id="program' . $last_serial . '" autocomplete="off">' . $new_admission_programs_dropdown . '</select>';
        $add .= '<br>'; // This adds a line break after the select box
        $add .= ' <input type="checkbox" class="custom-checkbox ml-lg-1" value="1" name="items[' . $last_serial . '][is_new_admission]" id="is_new_admission_' . $last_serial . '">';
        $add .= '<label for="is_new_admission_' . $last_serial . '" class="font-bold ml-lg-2 mt-lg-2"> New Admission</label>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][semester]" class="form-control w-auto semester" id="semester' . $last_serial . '" autocomplete="off"></select>';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="number" name="items[' . $last_serial . '][degree_duration_year]" class="form-control w-auto degree_duration_year" id=\"degree_duration_year\">';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="text" name="items[' . $last_serial . '][class_offer_type]" class="form-control w-auto class_offer_type" id=\"class_offer_type\">';
        $add .= '</td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_fall calculate" id="fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][fee_fall]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_spring calculate" id="fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][fee_spring]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_fall fall_calcualtion" id="exist_std_fall_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_fall]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_spring spring_calcualtion" id="exist_std_spring_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_spring]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_fall fall_calcualtion" id="total_fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_fall]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_spring spring_calcualtion" id="total_fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_spring]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_spring calculate" name="items[' . $last_serial . '][total]" id="grand_total_fee_' . $last_serial . '" readonly></td>';
        $add .= '<input type="hidden" class="form-control w-auto active grand_total_fee calculate" id="active" name="items[' . $last_serial . '][active]" readonly>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add
        ]);
    }

    public function proposedAnnualBudgetExistStudentStore(Request $request)
    {
        $pabs_no = DB::table('annual_budget_of_ext_std')->max('id');

        if ($pabs_no == null) {
            $pabs_no = 1;
        } else {
            $pabs_no = $pabs_no + 1;
        }

        $rules = [
            "date" => 'required',
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'date.required' => 'The date field is required.',
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The company field is required.',
            'institute_code.required' => 'The company field is required.',
            'budget_group_acc.required' => 'The items field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_of_ext_std')
            ->where('budget_year', $request->budget_year)
            ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetexiststudents-create')->with('error', 'PABES Already Exists');
        } else {

            $pabes_id = DB::table('annual_budget_of_ext_std')->insertGetId([
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                // 'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                // 'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('annual_budget_of_ext_std_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                if (isset($request->department_code)) {
                    $depart = $request->department_code;
                } else {
                    $depart = null;
                }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['program'])) {
                    $getprogramname = DB::table('programs')->where('program_id', $item['program'])->first();
                    if (isset($item['is_new_admission'])) {
                        $is_admission = 1;
                    } else {
                        $is_admission = 0;
                    }

                    DB::table('annual_budget_of_ext_std_items')->insert([
                        'id' => $new_id,
                        'pabes_id' => $pabes_id,
                        'program_id' => $item['program'],
                        'program' => $getprogramname->program_name,
                        'semester' => $item['semester'],
                        'degree_duration_year' => $item['degree_duration_year'],
                        'class_offer_type' => $item['class_offer_type'],
                        'fee_fall' => $item['fee_fall'],
                        'fee_spring' => $item['fee_spring'],
                        'exist_std_fall' => $item['exist_std_fall'],
                        'exist_std_spring' => $item['exist_std_spring'],
                        'total_fee_fall' => $item['total_fee_fall'],
                        'total_fee_spring' => $item['total_fee_spring'],
                        'total' => $item['total'],
                        'institute_code' => $request->institute_code,
                        'is_new_admission' => $is_admission,
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Existing Students Created'
            ]);

            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }


    public function proposedAnnualBudgetExistStudentPdf($id)
    {
        $pabes = DB::table('annual_budget_of_ext_std as pabes')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabes.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabes.institute_code')
            ->join('acc_budget_group_accounts', 'pabes.budget_group_acc', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->select('pabes.*', 'pabes.id as id', 'ac.company_name', 'ai.institute_name', 'acc_budget_group_accounts.budget_group_acc as budget_group_acc', 'acc_budget_group_accounts.budget_group_acc_code')
            ->where('pabes.id', $id)
            // ->limit(1)
            ->get();

        $pabes_list = DB::select("SELECT
             program,
             semester,
             degree_duration_year,
             class_offer_type,
             fee_fall,
             fee_spring,
             exist_std_fall,
             exist_std_spring,
             total_fee_fall,
             total_fee_spring,
             total,
             status,
             id
            FROM annual_budget_of_ext_std_items where pabes_id='" . $id . "'
            ORDER BY id ASC");

        $data = [
            'pabs' => $pabes,
            'paboi_list' => $pabes_list
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_exist_students.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Existing Students.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_exist_students.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->Stream('proposed_annual_budget_existing_students.pdf');
    }


    public function getProgramsSemester(Request $request)
    {
        $std_semester_list = DB::select("
        SELECT semester_name, semester_id 
        FROM semesters
        WHERE semester_id IN (
            SELECT semester_id 
            FROM program_semesters 
            WHERE semester_id > 0 
            AND program_id = ?
        ) 
        ORDER BY semester_id
    ", [$request->program_id]);

        $degree_duration_year = DB::table('programs')
            ->where('program_id', $request->program_id)
            ->pluck('duration_in_years')
            ->first();

        $semester_list_dropdown = '<option value="">Select Semester</option>';
        foreach ($std_semester_list as $item) {
            $semester_list_dropdown .= '<option value="' . $item->semester_id . '">' . $item->semester_name . '</option>';
        }

        return response()->json([
            'semester_list_dropdown' => $semester_list_dropdown,
            'degree_duration_input' => $degree_duration_year,
        ]);
    }



    //   public function getProgramsSemester(Request $request)
    // {
    //     // dd($request->all());
    //     $std_semester_list = DB::select("
    //         SELECT semester_name, semester_id 
    //         FROM semesters
    //         WHERE semester_id IN (
    //             SELECT semester_id 
    //             FROM program_semesters 
    //             WHERE semester_id > 0 
    //             AND program_id = ?
    //         ) 
    //         ORDER BY semester_id
    //     ", [$request->program_id]);

    //     // dd($std_semester_list);
    //     $semester_list_dropdown = '<option value="">Select Semester</option>';

    //     foreach ($std_semester_list as $item) {
    //         $semester_list_dropdown .= '<option value="' . $item->semester_id . '">' . $item->semester_name . '</option>';
    //     }

    //     return response()->json([
    //         'semester_list_dropdown' => $semester_list_dropdown,
    //     ]);
    // }



    //  //Proposed Annual Budget For Students Transport Fee Income

    public function proposedAnnualBudgetStudentsTransportCreate(Request $request)
    {
        try {
            $pabst_list = DB::table('annual_budget_std_transport_items')->where('status', 'Active')->get();

            $pabst_id = DB::table('annual_budget_std_transport')->max('id');

            if ($pabst_id == null) {
                $pabst_id = 1;
            } else {
                $pabst_id = $pabst_id + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();

            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();


            if (in_array($login_userid, [1002899, 1005211])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();
                $pabst = DB::table('annual_budget_std_transport')->where('status', 'Active')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->where('institute_code', $get_emp_data->ums_institute)
                    ->get();

                $pabst = DB::table('annual_budget_std_transport')->where('status', 'Active')->where('institute_code', $get_emp_data->ums_institute)->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $department = DB::table('acc_department')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->where('budget_acc_type_code', 'BGAT0006')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->where('budget_group_acc_code', 'BGOE0010')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
            $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            $transport_station = DB::table('transport_station')->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_students_transport.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'transport_station',
                    'employees',
                    'designations',
                    'payrolls',
                    'items',
                    'pabst_id',
                    'pabst_list',
                    'pabst',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetStudentsTransportEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();
        $transport_station = DB::table('transport_station')->get();

        $pabst = DB::table('annual_budget_std_transport')->where('status', 'Active')->where('id', $id)->orderby('department_code', 'asc')->first();

        $institute = DB::table('acc_institute')->where('institute_code', $pabst->institute_code)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institute->old_id)->first();

        $pabsti = DB::table('annual_budget_std_transport_items')->where('pabst_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_students_transport.edit',
            compact(
                'transport_station',
                'department',
                'pabst',
                'pabsti',
                'design',
                'institute',
            )
        );
    }

    public function proposedAnnualBudgetStudentsTransportUpdate(Request $request, $pabes_id)
    {
        $table_id = DB::table('annual_budget_of_ext_std_items')->max('id');
        $new_id = $table_id + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['is_new_admission'])) {
                    $is_new_admission = 1;
                } else {
                    $is_new_admission = 0;
                }
                if (isset($item['pabst_id'])) {
                    DB::table('annual_budget_std_transport_items')
                        ->where('id', $item['pabst_id'])
                        ->update([
                            'routes' => $item['routes'],
                            'routes_rate_per_month' => $item['routes_rate_per_month'],
                            'no_of_exist_std' => $item['no_of_exist_std'],
                            'no_of_new_intake' => $item['no_of_new_intake'],
                            'total_no_of_std' => $item['total_no_of_std'],
                            'budget_income_exist_std' => $item['budget_income_exist_std'],
                            'budget_income_new_std' => $item['budget_income_new_std'],
                            'total_budget_income' => $item['total_budget_income'],
                            'budget_month' => $item['budget_month'],
                            'budget_income' => $item['budget_income'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {
                    DB::table('annual_budget_std_transport_items')->insert([
                        'id' => $new_id,
                        'pabst_id' => $request->parent_id,
                        'routes' => $item['routes'],
                        'routes_rate_per_month' => $item['routes_rate_per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget Of Existing Students & New Admission Updated'
        ]);
    }

    public function proposedAnnualBudgetStudentsTransportDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('annual_budget_std_transport_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'Annual Budget Of Exist Students Deleted Successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }

    public function appendrow_forappendrowstudentstransport(Request $request)
    {
        $institute_id = $request->institute_id;
        $last_serial = $request->last_serial + 1;
        $add = '';
        $institute = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        // $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->orderby('department_code', 'asc')->first();
        $institutes_id = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->first();

        //$new_admission_programs = DB::table('programs')->get();
        $new_admission_programs = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->get();
        $transport_station = DB::table('transport_station')->get();

        $std_semester_list = DB::select("select semester_name,semester_id from semesters order by semester_id asc");

        $new_admission_programs_dropdown = '';
        $transport_station_dropdown = '';
        $semester_list_dropdown = '';

        foreach ($new_admission_programs as $key => $item) {
            $new_admission_programs_dropdown .= '<option value="' . $item->program_name . '">&nbsp;' . $item->program_name . '</option>';
        }

        foreach ($transport_station as $key => $item) {
            $transport_station_dropdown .= '<option value="' . $item->transport_station . '">&nbsp;' . $item->transport_station . '</option>';
        }

        foreach ($std_semester_list as $key => $item) {
            $semester_list_dropdown .= '<option value="' . $item->semester_name . '">&nbsp;' . $item->semester_name . '</option>';
        }

        $add .= '<tr data-id="' . $last_serial . '">';
        $add .= '<td style="text-align:center;padding: 18px;">';
        $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][routes]" class="form-control w-auto routes" id="program" autocomplete="off">' . $transport_station . '</select>';
        $add .= '<br>'; // This adds a line break after the select box
        $add .= ' <input type="checkbox" class="custom-checkbox ml-lg-1" value="1" name="items[' . $last_serial . '][is_new_admission]" id="is_new_admission_' . $last_serial . '">';
        $add .= '<label for="is_new_admission_' . $last_serial . '" class="font-bold ml-lg-2 mt-lg-2"> New Admission</label>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][semester]" class="form-control w-auto semester" id="semester" autocomplete="off">' . $semester_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="number" name="items[' . $last_serial . '][degree_duration_year]" class="form-control w-auto degree_duration_year" id=\"degree_duration_year\">';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="text" name="items[' . $last_serial . '][class_offer_type]" class="form-control w-auto class_offer_type" id=\"class_offer_type\">';
        $add .= '</td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_fall fall_calcualtion" id="fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][fee_fall]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_spring spring_calcualtion" id="fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][fee_spring]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_fall fall_calcualtion" id="exist_std_fall_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_fall]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_spring spring_calcualtion" id="exist_std_spring_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_spring]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_fall" id="total_fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_fall]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_spring" id="total_fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_spring]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total" name="items[' . $last_serial . '][total]" id="grand_total_fee_' . $last_serial . '" readonly></td>';
        $add .= '<input type="hidden" class="form-control w-auto active" id="active" name="items[' . $last_serial . '][active]" readonly>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add
        ]);
    }

    public function appendrow_foreditrowstudentstransport(Request $request)
    {
        $institute_id = $request->institute_id;
        $last_serial = $request->last_serial + 1;
        $add = '';
        $institute = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        // $pabes = DB::table('annual_budget_of_ext_std')->where('status', 'Active')->orderby('department_code', 'asc')->first();
        $institutes_id = DB::table('acc_institute')->where('institute_code', $institute_id)->first();
        $institute_old_id = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->first();

        //$new_admission_programs = DB::table('programs')->get();
        $new_admission_programs = DB::table('programs')->where('faculty_id', $institutes_id->old_id)->get();

        $std_semester_list = DB::select("select semester_name,semester_id from semesters order by semester_id asc");

        $new_admission_programs_dropdown = '';
        $semester_list_dropdown = '';

        foreach ($new_admission_programs as $key => $item) {
            $new_admission_programs_dropdown .= '<option value="' . $item->program_name . '">&nbsp;' . $item->program_name . '</option>';
        }

        foreach ($std_semester_list as $key => $item) {
            $semester_list_dropdown .= '<option value="' . $item->semester_name . '">&nbsp;' . $item->semester_name . '</option>';
        }

        $add .= '<tr data-id="' . $last_serial . '">';
        $add .= '<td style="text-align:center;padding: 18px;">';
        $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][program]" class="form-control w-auto program" id="program" autocomplete="off">' . $new_admission_programs_dropdown . '</select>';
        $add .= '<br>'; // This adds a line break after the select box
        $add .= ' <input type="checkbox" class="custom-checkbox ml-lg-1" value="1" name="items[' . $last_serial . '][is_new_admission]" id="is_new_admission_' . $last_serial . '">';
        $add .= '<label for="is_new_admission_' . $last_serial . '" class="font-bold ml-lg-2 mt-lg-2"> New Admission</label>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= ' <select name="items[' . $last_serial . '][semester]" class="form-control w-auto semester" id="semester" autocomplete="off">' . $semester_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="number" name="items[' . $last_serial . '][degree_duration_year]" class="form-control w-auto degree_duration_year" id=\"degree_duration_year\">';
        $add .= '</td>';
        $add .= ' <td>';
        $add .= '<input type="text" name="items[' . $last_serial . '][class_offer_type]" class="form-control w-auto class_offer_type" id=\"class_offer_type\">';
        $add .= '</td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_fall fall_calcualtion" id="fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][fee_fall]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto fee_spring spring_calcualtion" id="fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][fee_spring]" data-id="' . $last_serial . '" data-amount="0"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_fall fall_calcualtion" id="exist_std_fall_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_fall]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto exist_std_spring spring_calcualtion" id="exist_std_spring_' . $last_serial . '" name="items[' . $last_serial . '][exist_std_spring]" data-id="' . $last_serial . '" data-amount="50"></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_fall" id="total_fee_fall_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_fall]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total_fee_spring" id="total_fee_spring_' . $last_serial . '" name="items[' . $last_serial . '][total_fee_spring]" readonly></td>';
        $add .= '<td><input type="number" class="form-control w-auto total" name="items[' . $last_serial . '][total]" id="grand_total_fee_' . $last_serial . '" readonly></td>';
        $add .= '<input type="hidden" class="form-control w-auto active" id="active" name="items[' . $last_serial . '][active]" readonly>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add
        ]);
    }

    public function proposedAnnualBudgetStudentsTransport_getstds(Request $request)
    {
        $selectedinstituteCode = $request->input('institute_code');

        $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
        $students = DB::select("select transport_station_id,
               (select transport_station from transport_station where transport_station_id = a.transport_station_id) as station,
               (select fee_amount from transport_station where transport_station_id = a.transport_station_id) as fee_amount,
               count(*) as student_count from students_enrollment_report a where transport_status = 'Active'
               and transport_station_id is not null and project_id = '" . $projectOld . "'
                group by transport_station_id order by transport_station_id");

        $rowsHtml = '';
        $total_stds = 0;
        $total_fee = 0;

        foreach ($students as $index => $student) {

            $total_stds += $student->fee_amount;
            $total_fee += $student->student_count;

            $rowsHtml .= "<tr data-id=\"{$index}\">
                           <td style=\"text-align:center;padding: 18px;\">
                               <input type=\"checkbox\" class=\"deleteRowbyCheckbox\">
                           </td>
                           <td align=\"center\" id=\"list_items_code\">
                               <input type=\"text\" name=\"items[{$index}][routes]\" id=\"routes_{$index}\" value=\"{$student->station}\" row_index=\"{$index}\" class=\"expened-text routes\" readonly>
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][routes_rate_per_month]\" value=\"{$student->fee_amount}\" id=\"routes_rate_per_month_{$index}\" row_index=\"{$index}\" class=\"expened-text routes_rate_per_month\">
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][no_of_exist_std]\" id=\"no_of_exist_std_{$index}\" value=\"{$student->student_count}\" row_index=\"{$index}\" class=\"expened-text no_of_exist_std\">
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][no_of_new_intake]\" id=\"no_of_new_intake_{$index}\" row_index=\"{$index}\" class=\"expened-text no_of_new_intake\" required>
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][total_no_of_std]\" id=\"total_no_of_std_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_std\" readonly>
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][budget_income_exist_std]\" id=\"budget_income_exist_std_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income_exist_std\" readonly>
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][budget_income_new_std]\" id=\"budget_income_new_std_{$index}\" class=\"expened-text budget_income_new_std\" row_index=\"{$index}\" readonly>
                           </td>
                           <td align=\"center\">
                               <input type=\"number\" name=\"items[{$index}][total_budget_income]\" id=\"total_budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text total_budget_income\" readonly>
                           </td>
                           <td align=\"center\">
                               <input type=\"text\" name=\"items[{$index}][budget_month]\" id=\"budget_month_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_month\" required>
                           </td>
                           <td align=\"center\">
                               <input type=\"text\" name=\"items[{$index}][budget_income]\" id=\"budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income\" readonly>
                           </td>
                       </tr>";
        }

        return response()->json(['html' => $rowsHtml, 'total_stds' => $total_stds, 'total_fee' => $total_fee]);
    }

    public function proposedAnnualBudgetStudentsTransportStore(Request $request)
    {
        $pabst_no = DB::table('annual_budget_std_transport')->max('id');

        if ($pabst_no == null) {
            $pabst_no = 1;
        } else {
            $pabst_no = $pabst_no + 1;
        }

        $rules = [
            "date" => 'required',
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'date.required' => 'The date field is required.',
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The field is required.',
            'institute_code.required' => 'The field is required.',
            'budget_type.required' => 'The field is required.',
            'budget_group_acc.required' => 'The field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_std_transport')
            ->where('budget_year', $request->budget_year)
            ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
            // ->where('pabvp_no', $request->pabvp_no)
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where('budget_type', $request->budget_type)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetstudentstransport-create')->with('error', 'PABST Already Exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
        } else {

            $pabst_id = DB::table('annual_budget_std_transport')->insertGetId([
                // 'pabvp_no' => $pabst_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                // 'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('annual_budget_std_transport_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                // if (isset($request->department_code)) {
                //     $depart = $request->department_code;
                // } else {
                //     $depart = null;
                // }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['routes'])) {

                    DB::table('annual_budget_std_transport_items')->insert([
                        'id' => $new_id,
                        'pabst_id' => $pabst_id,
                        'routes' => $item['routes'],
                        'routes_rate_per_month' => $item['routes_rate_per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Vacant Position Created'
            ]);
            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }

    public function proposedAnnualBudgetStudentsTransportPdf($id)
    {
        $pabst = DB::table('annual_budget_std_transport as pabst')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabst.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabst.institute_code')
            ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'pabst.budget_group_acc')
            ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'pabst.budget_type')
            ->where('pabst.id', $id)
            ->select('pabst.*', 'pabst.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'pabst.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
            ->get();

        foreach ($pabst as $key => $item) {
            $items = DB::table('annual_budget_std_transport_items as pabsti')
                // ->join('acc_department as ad', 'ad.department_code', '=', 'pabsti.department_id')
                ->where('pabsti.pabst_id', $id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $pabst[$key]->items = $items->toArray();
        }

        $pabst[0]->emp_name = Auth::user()->emp_name;
        $pabst[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'pabst' => $pabst[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_transport.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Students Transport.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_transport.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_students_transport.pdf');
    }






    //  //Proposed Annual Budget For Students Transport Fee Income

    // public function proposedAnnualBudgetStudentsTransportCreate(Request $request)
    // {
    //     try {
    //         $pabst = DB::table('annual_budget_std_transport')->where('status', 'Active')->get();

    //         $pabst_list = DB::table('annual_budget_std_transport_items')->where('status', 'Active')->get();

    //         $pabst_no = DB::table('annual_budget_std_transport')->max('id');

    //         if ($pabst_no == null) {
    //             $pabst_no = 1;
    //         } else {
    //             $pabst_no = $pabst_no + 1;
    //         }

    //         $companies = DB::table('acc_companies')->select('*')->get();
    //         $payrolls = DB::table('payroll_history')->select('*')->get();
    //         $employees = DB::table('employees')->where('emp_status', 'Active')->get();
    //         $institutes = DB::table('acc_institute')->select('*')->get();
    //         $projects = DB::table('acc_operating_units')->select('*')->get();
    //         $institutes = DB::table('acc_institute')->select('*')->get();
    //         $faculties = DB::table('acc_faculties')->select('*')->get();
    //         $department = DB::table('acc_department')->select('*')->get();
    //         $designations = DB::table('emp_designation')->get();
    //         $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
    //         $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();
    //         $years = DB::table('acc_financial_year')->where('status', 'Active')->get();
    //         $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

    //         $items = DB::table('acc_items')
    //             ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //             ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
    //             ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
    //             // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
    //             ->get();

    //         return view(
    //             'accounts.finance.annual_budget.proposed_annual_budget_students_transport.create',
    //             compact(
    //                 'companies',
    //                 'projects',
    //                 'institutes',
    //                 'faculties',
    //                 'department',
    //                 'budget_account_type',
    //                 'budget_group_accounts',
    //                 'employees',
    //                 'designations',
    //                 'payrolls',
    //                 'items',
    //                 'pabst_no',
    //                 'pabst_list',
    //                 'pabst',
    //                 'years'
    //             )
    //         );
    //     } catch (Exception $e) {
    //         return response()->json('exception/error');
    //     }
    // }

    // public function proposedAnnualBudgetStudentsTransport_getstds(Request $request)
    // {
    //     $selectedinstituteCode = $request->input('institute_code');

    //     $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
    //     $facultyCode = $institute ? $institute->faculty_code : null;
    //     $projectCode = $institute ? $institute->project_code : null;

    //     $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
    //     $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

    //     $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
    //     $projectOld = $project ? $project->old_project_id : null;

    //     // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
    //     $students = DB::select("select
    //         transport_station_id,
    //         (select transport_station
    //             from transport_station
    //             where transport_station_id = a.transport_station_id) as station,
    //         (select fee_amount
    //             from transport_station
    //             where transport_station_id = a.transport_station_id) as fee_amount,
    //         count(*) as student_count
    //     from students_enrollment_report a
    //     where transport_status = 'Active'
    //         and transport_station_id is not null
    //         and project_id = '" . $projectOld . "'
    //     group by transport_station_id
    //     order by transport_station_id");


    //     $rowsHtml = '';
    //     $total_stds = 0;
    //     $total_fee = 0;

    //     foreach ($students as $index => $student) {

    //         $total_stds += $student->fee_amount;
    //         $total_fee += $student->student_count;

    //         $rowsHtml .= "<tr data-id=\"{$index}\">
    //                     <td style=\"text-align:center;padding: 18px;\">
    //                         <input type=\"checkbox\" class=\"deleteRowbyCheckbox\">
    //                     </td>
    //                     <td align=\"center\" id=\"list_items_code\">
    //                         <input type=\"text\" name=\"items[{$index}][routes]\" id=\"routes_{$index}\" value=\"{$student->station}\" row_index=\"{$index}\" class=\"expened-text routes\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][routes_rate_per_month]\" value=\"{$student->fee_amount}\" id=\"routes_rate_per_month_{$index}\" row_index=\"{$index}\" class=\"expened-text routes_rate_per_month\">
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][no_of_exist_std]\" id=\"no_of_exist_std_{$index}\" value=\"{$student->student_count}\" row_index=\"{$index}\" class=\"expened-text no_of_exist_std\">
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][no_of_new_intake]\" id=\"no_of_new_intake_{$index}\" row_index=\"{$index}\" class=\"expened-text no_of_new_intake\" required>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][total_no_of_std]\" id=\"total_no_of_std_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_std\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][budget_income_exist_std]\" id=\"budget_income_exist_std_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income_exist_std\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][budget_income_new_std]\" id=\"budget_income_new_std_{$index}\" class=\"expened-text budget_income_new_std\" row_index=\"{$index}\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][total_budget_income]\" id=\"total_budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text total_budget_income\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"text\" name=\"items[{$index}][budget_month]\" id=\"budget_month_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_month\" required>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"text\" name=\"items[{$index}][budget_income]\" id=\"budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income\" readonly>
    //                     </td>
    //                 </tr>";
    //     }

    //     return response()->json(['html' => $rowsHtml, 'total_stds' => $total_stds, 'total_fee' => $total_fee]);
    // }

    // public function proposedAnnualBudgetStudentsTransportStore(Request $request)
    // {
    //     // dd($request->all());
    //     $pabst_no = DB::table('annual_budget_std_transport')->max('id');

    //     if ($pabst_no == null) {
    //         $pabst_no = 1;
    //     } else {
    //         $pabst_no = $pabst_no + 1;
    //     }

    //     $rules = [
    //         "date" => 'required',
    //         'budget_year' => 'required',
    //         'company_code' => 'required',
    //         'institute_code' => 'required',
    //         'budget_type' => 'required',
    //         'budget_group_acc' => 'required',
    //     ];

    //     $messages = [
    //         'date.required' => 'The date field is required.',
    //         'budget_year.required' => 'The budget year field is required.',
    //         'company_code.required' => 'The field is required.',
    //         'institute_code.required' => 'The field is required.',
    //         'budget_type.required' => 'The field is required.',
    //         'budget_group_acc.required' => 'The field is required.',
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);

    //     if ($validator->fails()) {

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->withErrors($validator);
    //     }


    //     // dd($validator);



    //     $check_duplicate = DB::table('annual_budget_std_transport')
    //         ->where('budget_year', $request->budget_year)
    //         ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
    //         // ->where('pabvp_no', $request->pabvp_no)
    //         ->where('company_code', $request->company_code)
    //         ->where('department_code', $request->department_code)
    //         ->where('institute_code', $request->institute_code)
    //         ->where('budget_type', $request->budget_type)
    //         ->where('budget_group_acc', $request->budget_group_acc)
    //         ->count() > 0;

    //     if ($check_duplicate == true) {

    //         return redirect()->route('proposedannualbudgetstudentstransport-create')->with('error', 'PABST Already exists');
    //         // return redirect()
    //         //     ->back()
    //         //     ->withInput()
    //         //     ->withErrors($error);
    //     } else {

    //         $pabst_id = DB::table('annual_budget_std_transport')->insertGetId([
    //             // 'pabvp_no' => $pabst_no,
    //             'budget_year' => $request->budget_year,
    //             'date' => date('Y-m-d', strtotime($request->date)),
    //             'company_code' => $request->company_code,
    //             'department_code' => $request->department_code,
    //             'institute_code' => $request->institute_code,
    //             'budget_type' => $request->budget_type,
    //             'budget_group_acc' => $request->budget_group_acc,
    //             // 'budget_item' => $request->budget_item,
    //             'created_at' => date('Y-m-d'),
    //             'created_by' => auth()->user()->emp_id,
    //         ]);

    //         $table_id = DB::table('annual_budget_std_transport_items')->max('id');
    //         $new_id = $table_id + 1;

    //         foreach ($request->items as $index => $item) {
    //             $depart = '';
    //             $budget_group_acc = '';

    //             // if (isset($request->department_code)) {
    //             //     $depart = $request->department_code;
    //             // } else {
    //             //     $depart = null;
    //             // }

    //             if (isset($request->budget_group_acc)) {
    //                 $budget_group_acc = $request->budget_group_acc;
    //             } else {
    //                 $budget_group_acc = null;
    //             }

    //             if (isset($item['routes'])) {

    //                 DB::table('annual_budget_std_transport_items')->insert([
    //                     'id' => $new_id,
    //                     'pabst_id' => $pabst_id,
    //                     // 'department_id' => $request->department_code,
    //                     'routes' => $item['routes'],
    //                     'routes_rate_per_month' => $item['routes_rate_per_month'],
    //                     'no_of_exist_std' => $item['no_of_exist_std'],
    //                     'no_of_new_intake' => $item['no_of_new_intake'],
    //                     'total_no_of_std' => $item['total_no_of_std'],
    //                     'budget_income_exist_std' => $item['budget_income_exist_std'],
    //                     'budget_income_new_std' => $item['budget_income_new_std'],
    //                     'total_budget_income' => $item['total_budget_income'],
    //                     'budget_month' => $item['budget_month'],
    //                     'budget_income' => $item['budget_income'],
    //                     'created_at' => date('Y-m-d'),
    //                     'created_by' => auth()->user()->emp_id
    //                 ]);

    //                 $new_id++;
    //             }
    //         }

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Proposed Annual Budget Vacant Position Created'
    //         ]);
    //         // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
    //     }
    // }

    // public function proposedAnnualBudgetStudentsTransportPdf($id)
    // {
    //     $pabst = DB::table('annual_budget_std_transport as pabst')
    //         ->join('acc_companies as ac', 'ac.company_code', '=', 'pabst.company_code')
    //         ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabst.institute_code')
    //         ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'pabst.budget_group_acc')
    //         ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'pabst.budget_type')
    //         ->where('pabst.id', $id)
    //         ->select('pabst.*', 'pabst.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'pabst.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
    //         ->get();

    //     // dd($pabst);

    //     foreach ($pabst as $key => $item) {
    //         $items = DB::table('annual_budget_std_transport_items as pabsti')
    //             // ->join('acc_department as ad', 'ad.department_code', '=', 'pabsti.department_id')
    //             ->where('pabsti.pabst_id', $id)
    //             ->get();

    //         // dd($items);

    //         // Convert the $items collection to an array and assign it to a new property
    //         $pabst[$key]->items = $items->toArray();
    //     }

    //     $pabst[0]->emp_name = Auth::user()->emp_name;
    //     $pabst[0]->emp_id = Auth::user()->emp_id;

    //     $data = [
    //         'pabst' => $pabst[0]
    //     ];

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_transport.pdf', $data)->setPaper('a4', 'landscape');

    //     return $pdf->stream('proposed_annual_budget_students_transport.pdf');
    // }





    //  //Proposed Annual Budget For Other Employee

    public function proposedAnnualBudgetOtherEmpCreate(Request $request)
    {
        try {
            $paboe_list = DB::table('annual_budget_other_emp_items')->where('status', 'Active')->get();

            $paboe_no = DB::table('annual_budget_other_emp')->max('id');

            if ($paboe_no == null) {
                $paboe_no = 1;
            } else {
                $paboe_no = $paboe_no + 1;
            }

            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();

                $department = DB::table('acc_department')->select('*')->get();
                $paboe = DB::table('annual_budget_other_emp')->where('status', 'Active')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();

                $department = DB::table('acc_department')->whereIn('department_code', $get_emp_department)->select('*')->get();
                $paboe = DB::table('annual_budget_other_emp as a')->where('status', 'Active')
                    ->when(!empty($get_emp_department) && empty($get_emp_institute), function ($query) use ($get_emp_department) {
                        $query->whereIn('a.department_code', $get_emp_department);
                    })
                    ->when(!empty($get_emp_institute) && empty($get_emp_department), function ($query) use ($get_emp_institute) {
                        $query->whereIn('a.institute_code', $get_emp_institute);
                    })
                    ->when(!empty($get_emp_institute) && !empty($get_emp_department), function ($query) use ($get_emp_institute, $get_emp_department) {
                        $query->where(function ($q) use ($get_emp_institute, $get_emp_department) {
                            $q->where(function ($sub) use ($get_emp_institute, $get_emp_department) {
                                $sub->whereIn('a.department_code', $get_emp_department)
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_institute) {
                                $sub->whereNull('a.department_code')
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_department) {
                                $sub->whereNull('a.institute_code')
                                    ->whereIn('a.department_code', $get_emp_department);
                            });
                        });
                    })->get();
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $designations = DB::table('designations_all')->whereIn('designation', [
                'Daily Wages',
                'Overtime',
                'Visiting Honorarium',
                'Examination Charges',
                'HU PF Contribution',
                'FCPS/MCPS',
                'House Officer',
                'Internee'
            ])->get();

            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->where('budget_acc_type_code', 'BGAT0002')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->where('budget_group_acc', 'VISITING/HO/FCPS/TRAINEE/HUPF CONT.')->select('*')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();

            $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();
            $design = DB::table('designations_all')->whereIn('designation', [
                'Daily Wages',
                'Overtime',
                'Visiting Honorarium',
                'Examination Charges',
                'HU PF Contribution',
                'FCPS/MCPS',
                'House Officer',
                'Internee'
            ])->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_other_emp.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'employees',
                    'designations',
                    'design',
                    'payrolls',
                    'items',
                    'paboe_no',
                    'paboe_list',
                    'paboe',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetOtherEmpUpdate(Request $request, $paboe_id)
    {
        $table_id = DB::table('annual_budget_other_emp_items')->max('id');
        $new_id = $table_id + 1;

        $table_id_2 = DB::table('annual_budget_other_emp_items_proposed')->max('id');
        $new_id_2 = $table_id_2 + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['pob_id'])) {

                    if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {
                        // 1) Fetch the existing row
                        $original = DB::table('annual_budget_other_emp_items')
                            ->where('id', $item['pob_id'])
                            ->first();


                        // 2) Insert into the proposed table
                        if ($original) {
                            $draftData = (array) $original;
                            $draftData['created_at']    = $new_id_2;
                            $draftData['created_at']    = now();
                            $draftData['created_by']    = auth()->user()->emp_id;
                            // Add any other audit columns here…

                            DB::table('annual_budget_other_emp_items_proposed')
                                ->insert($draftData);
                        }
                    }




                    DB::table('annual_budget_other_emp_items')
                        ->where('id', $item['pob_id'])
                        ->update([
                            'designation' => $request->designation ?? $item['designation'],
                            'routes_rate_per_month' => $item['routes_rate_per_month'],
                            'no_of_exist_std' => $item['no_of_exist_std'],
                            'no_of_new_intake' => $item['no_of_new_intake'],
                            'total_no_of_std' => $item['total_no_of_std'],
                            'budget_income_exist_std' => $item['budget_income_exist_std'],
                            'budget_income_new_std' => $item['budget_income_new_std'],
                            'total_budget_income' => $item['total_budget_income'],
                            'budget_month' => $item['budget_month'],
                            'budget_income' => $item['budget_income'],
                            'remarks' => $item['remarks'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {

                    if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {

                        DB::table('annual_budget_other_emp_items_proposed')->insert([
                            'id' => $new_id_2,
                            'paboe_id' => $request->parent_id,
                            'designation' => $request->designation ?? $item['designation'],
                            'routes_rate_per_month' => $item['routes_rate_per_month'],
                            'no_of_exist_std' => $item['no_of_exist_std'],
                            'no_of_new_intake' => $item['no_of_new_intake'],
                            'total_no_of_std' => $item['total_no_of_std'],
                            'budget_income_exist_std' => $item['budget_income_exist_std'],
                            'budget_income_new_std' => $item['budget_income_new_std'],
                            'total_budget_income' => $item['total_budget_income'],
                            'budget_month' => $item['budget_month'],
                            'budget_income' => $item['budget_income'],
                            'remarks' => $item['remarks'],
                            'created_at' => date('Y-m-d'),
                            'created_by' => auth()->user()->emp_id,
                        ]);
                    }


                    DB::table('annual_budget_other_emp_items')->insert([
                        'id' => $new_id,
                        'paboe_id' => $request->parent_id,
                        'designation' => $request->designation ?? $item['designation'],
                        'routes_rate_per_month' => $item['routes_rate_per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
                $new_id_2++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget For Other Employee Updated'
        ]);
    }

    public function proposedAnnualBudgetOtherEmpEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $paboe = DB::table('annual_budget_other_emp')->where('status', 'Active')->orderby('department_code', 'asc')->get();

        $paboei = DB::table('annual_budget_other_emp_items')->where('paboe_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_other_emp.edit',
            compact(
                'department',
                'paboe',
                'paboei',
                'design',
            )
        );
    }

    public function proposedAnnualBudgetOtherEmpDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('annual_budget_other_emp_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'Other Employees Rows deleted successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }

    public function proposedAnnualBudgetOtherEmp_getstds(Request $request)
    {
        $selectedinstituteCode = $request->input('institute_code');

        $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
        $students = DB::select("select
            transport_station_id,
            (select transport_station
                from transport_station
                where transport_station_id = a.transport_station_id) as station,
            (select fee_amount
                from transport_station
                where transport_station_id = a.transport_station_id) as fee_amount,
            count(*) as student_count
        from students_enrollment_report a
        where transport_status = 'Active'
            and transport_station_id is not null
            and project_id = '" . $projectOld . "'
        group by transport_station_id
        order by transport_station_id");

        $rowsHtml = '';
        $total_stds = 0;
        $total_fee = 0;

        foreach ($students as $index => $student) {

            $total_stds += $student->fee_amount;
            $total_fee += $student->student_count;

            $rowsHtml .= "<tr data-id=\"{$index}\">
                        <td style=\"text-align:center;padding: 18px;\">
                            <input type=\"checkbox\" class=\"deleteRowbyCheckbox\">
                        </td>
                        <td align=\"center\" id=\"list_items_code\">
                            <input type=\"text\" name=\"items[{$index}][routes]\" id=\"routes_{$index}\" value=\"{$student->station}\" row_index=\"{$index}\" class=\"expened-text routes\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][routes_rate_per_month]\" value=\"{$student->fee_amount}\" id=\"routes_rate_per_month_{$index}\" row_index=\"{$index}\" class=\"expened-text routes_rate_per_month\">
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][no_of_exist_std]\" id=\"no_of_exist_std_{$index}\" value=\"{$student->student_count}\" row_index=\"{$index}\" class=\"expened-text no_of_exist_std\">
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][no_of_new_intake]\" id=\"no_of_new_intake_{$index}\" row_index=\"{$index}\" class=\"expened-text no_of_new_intake\" required>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][total_no_of_std]\" id=\"total_no_of_std_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_std\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][budget_income_exist_std]\" id=\"budget_income_exist_std_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income_exist_std\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][budget_income_new_std]\" id=\"budget_income_new_std_{$index}\" class=\"expened-text budget_income_new_std\" row_index=\"{$index}\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][total_budget_income]\" id=\"total_budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text total_budget_income\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"text\" name=\"items[{$index}][budget_month]\" id=\"budget_month_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_month\" required>
                        </td>
                        <td align=\"center\">
                            <input type=\"text\" name=\"items[{$index}][budget_income]\" id=\"budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income\" readonly>
                        </td>
                    </tr>";
        }

        return response()->json(['html' => $rowsHtml, 'total_stds' => $total_stds, 'total_fee' => $total_fee]);
    }

    public function proposedAnnualBudgetOtherEmpStore(Request $request)
    {
        $paboe_no = DB::table('annual_budget_other_emp')->max('id');

        if ($paboe_no == null) {
            $paboe_no = 1;
        } else {
            $paboe_no = $paboe_no + 1;
        }

        $rules = [
            "date" => 'required',
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'date.required' => 'The date field is required.',
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The field is required.',
            'institute_code.required' => 'The field is required.',
            'budget_type.required' => 'The field is required.',
            'budget_group_acc.required' => 'The field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_other_emp')
            ->where('budget_year', $request->budget_year)
            ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
            // ->where('pabvp_no', $request->pabvp_no)
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where('budget_type', $request->budget_type)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetotheremp-create')->with('error', 'PABOE Already Exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
        } else {

            $paboe_id = DB::table('annual_budget_other_emp')->insertGetId([
                // 'pabvp_no' => $pabst_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                // 'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('annual_budget_other_emp_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                // if (isset($request->department_code)) {
                //     $depart = $request->department_code;
                // } else {
                //     $depart = null;
                // }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['designation'])) {

                    DB::table('annual_budget_other_emp_items')->insert([
                        'id' => $new_id,
                        'paboe_id' => $paboe_id,
                        // 'department_id' => $request->department_code,
                        'designation' => $item['designation'],
                        'routes_rate_per_month' => $item['routes_rate_per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Other Employee Created'
            ]);
            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }

    public function proposedAnnualBudgetOtherEmpPdf($id)
    {
        $paboe = DB::table('annual_budget_other_emp as paboe')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'paboe.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'paboe.institute_code')
            ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'paboe.budget_group_acc')
            ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'paboe.budget_type')
            ->where('paboe.id', $id)
            ->select('paboe.*', 'paboe.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'paboe.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
            ->get();

        foreach ($paboe as $key => $item) {
            $items = DB::table('annual_budget_other_emp_items as paboei')
                // ->join('acc_department as ad', 'ad.department_code', '=', 'pabsti.department_id')
                ->where('paboei.paboe_id', $id)
                ->orderby('paboei.routes_rate_per_month', 'desc')
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $paboe[$key]->items = $items->toArray();
        }

        $paboe[0]->emp_name = Auth::user()->emp_name;
        $paboe[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'paboe' => $paboe[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_emp.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Other Employeeو.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_emp.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_other_employee.pdf');
    }




    //  //Proposed Annual Budget For Students Hostel Fee Income

    public function proposedAnnualBudgetStudentsHostelCreate(Request $request)
    {
        try {
            $pabsh_list = DB::table('annual_budget_std_hostel_items')->where('status', 'Active')->get();

            $pabsh_no = DB::table('annual_budget_std_hostel')->max('id');

            if ($pabsh_no == null) {
                $pabsh_no = 1;
            } else {
                $pabsh_no = $pabsh_no + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

            if (in_array($login_userid, [1002899, 1005211, 1005713])) {

                $institutes = DB::table('acc_institute')
                    ->whereIn('institute_code', ['HUBH', 'HUGH'])
                    ->select('*')
                    ->get();
                $pabsh = DB::table('annual_budget_std_hostel')->where('status', 'Active')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->where('institute_code', $get_emp_data->ums_institute)
                    ->get();
                $pabsh = DB::table('annual_budget_std_hostel')->where('status', 'Active')->where('institute_code', $get_emp_data->ums_institute)->get();
            }

            //$institutes = DB::table('acc_institute')->select('*')->get();
            $faculties = DB::table('acc_faculties')->select('*')->get();
            $department = DB::table('acc_department')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->where('budget_group_acc_code', 'BGOE0098')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
            $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_students_hostel.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'employees',
                    'designations',
                    'payrolls',
                    'items',
                    'pabsh_no',
                    'pabsh_list',
                    'pabsh',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetStudentsHostelEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $pabsh = DB::table('annual_budget_std_hostel')->where('status', 'Active')->orderby('department_code', 'asc')->get();

        $pabshi = DB::table('annual_budget_std_hostel_items')->where('pabsh_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_students_hostel.edit',
            compact(
                'department',
                'pabsh',
                'pabshi',
                'design',
            )
        );
    }


    public function proposedAnnualBudgetStudentsHostelUpdate(Request $request, $pabsh_id)
    {
        $table_id = DB::table('annual_budget_std_hostel_items')->max('id');
        $new_id = $table_id + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['pabsh_id'])) {
                    DB::table('annual_budget_std_hostel_items')
                        ->where('id', $item['pabsh_id'])
                        ->update([
                            'fee_type' => $item['fee_type'],
                            'total_no_of_beds' => $item['total_no_of_beds'],
                            'per_month' => $item['per_month'],
                            'no_of_exist_std' => $item['no_of_exist_std'],
                            'no_of_new_intake' => $item['no_of_new_intake'],
                            'total_no_of_std' => $item['total_no_of_std'],
                            'budget_income_exist_std' => $item['budget_income_exist_std'],
                            'budget_income_new_std' => $item['budget_income_new_std'],
                            'total_budget_income' => $item['total_budget_income'],
                            'budget_month' => $item['budget_month'],
                            'budget_income' => $item['budget_income'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {
                    DB::table('annual_budget_std_hostel_items')->insert([
                        'id' => $new_id,
                        'pabsh_id' => $request->parent_id,
                        'fee_type' => $item['fee_type'],
                        'total_no_of_beds' => $item['total_no_of_beds'],
                        'per_month' => $item['per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget For Students Hostel Fee Income Updated'
        ]);
    }

    public function proposedAnnualBudgetStudentsHostelDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('annual_budget_std_hostel_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'Students Hostel Fee Income Rows Deleted Successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }

    public function proposedAnnualBudgetStudentsHostel_getstds(Request $request)
    {
        $selectedinstituteCode = $request->input('institute_code');

        $institute = $request->input('institute_code');
        $departmet = $request->input('department_code');

        $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
        // $students = DB::select("select
        //     transport_station_id,
        //     (select transport_station
        //         from transport_station
        //         where transport_station_id = a.transport_station_id) as station,
        //     (select fee_amount
        //         from transport_station
        //         where transport_station_id = a.transport_station_id) as fee_amount,
        //     count(*) as student_count
        // from students_enrollment_report a
        // where transport_status = 'Active'
        //     and transport_station_id is not null
        //     and project_id = '" . $projectOld . "'
        // group by transport_station_id
        // order by transport_station_id");

        if ($selectedinstituteCode == "HUBH") {
            $hostel_id = 1;
        } elseif ($selectedinstituteCode == "HUGH") {
            $hostel_id = 2;
        } else {
            $hostel_id = 0;
        }

        $student =  DB::table('students_enrollment_report')
            ->select('hostel_room_no', 'hostel_id', DB::raw('count(*) as count'))
            ->where('hostel_status', 'Active')
            //->where('project_id', $projectOld)
            ->where('hostel_id', $hostel_id)
            ->groupBy('hostel_room_no', 'hostel_id')
            ->get();

        $result = DB::select(DB::raw("
        SELECT AMOUNT
        FROM (
            SELECT AMOUNT
            FROM STUDENT_HOSTEL_MONTHLY_PACKAGE
            WHERE AMOUNT IN (
                SELECT AMOUNT
                FROM STUDENT_HOSTEL_MONTHLY_PACKAGE
                GROUP BY AMOUNT
                HAVING COUNT(*) > 1
            )
        )
        WHERE ROWNUM = 1
        "));

        $rowsHtml = '';
        $total_stds = 0;
        $total_fee = 0;

        // foreach ($students as $index => $student) {

        //     $total_stds += $student->fee_amount;
        //     $total_fee += $student->student_count;

        if (isset($student[0]->count)) {
            $total_std = $student[0]->count;
        } else {
            $total_std = 0;
        }

        if (isset($result[0]->amount)) {
            $per_month_amount = $result[0]->amount;
        } else {
            $per_month_amount = 0;
        }

        $index = 1;
        foreach ($student as $std) {

            $new_intake_c = 500 - $total_std;
            $rowsHtml .= "<tr data-id=\"{$index}\">
                        <td style=\"text-align:center;padding: 18px;\">
                            <input type=\"checkbox\" class=\"deleteRowbyCheckbox\">
                        </td>
                        <td align=\"center\" id=\"list_items_code\">
                            <input type=\"text\" name=\"items[{$index}][fee_type]\" id=\"fee_type_{$index}\" value=\"{$std->hostel_room_no}\" row_index=\"{$index}\" class=\"expened-text fee_type\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][total_no_of_beds]\" value=\"500\" id=\"total_no_of_beds_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_beds\">
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][per_month]\" id=\"routes_rate_per_month_{$index}\" value=\"{$per_month_amount}\" row_index=\"{$index}\" class=\"expened-text routes_rate_per_month\">
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][no_of_exist_std]\" id=\"no_of_exist_std_{$index}\" value=\"{$total_std}\" row_index=\"{$index}\" class=\"expened-text no_of_exist_std\" required>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][no_of_new_intake]\" id=\"no_of_new_intake_{$index}\" value=\"{$new_intake_c}\" row_index=\"{$index}\" class=\"expened-text no_of_new_intake\" required>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][total_no_of_std]\" id=\"total_no_of_std_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_std\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][budget_income_exist_std]\" id=\"budget_income_exist_std_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income_exist_std\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][budget_income_new_std]\" id=\"budget_income_new_std_{$index}\" class=\"expened-text budget_income_new_std\" row_index=\"{$index}\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"number\" name=\"items[{$index}][total_budget_income]\" id=\"total_budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text total_budget_income\" readonly>
                        </td>
                        <td align=\"center\">
                            <input type=\"text\" name=\"items[{$index}][budget_month]\" id=\"budget_month_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_month\" required>
                        </td>
                        <td align=\"center\">
                            <input type=\"text\" name=\"items[{$index}][budget_income]\" id=\"budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income\" readonly>
                        </td>
                    </tr>";

            $index++;
        }

        return response()->json(['html' => $rowsHtml, 'total_stds' => $total_stds, 'total_fee' => $total_fee]);
    }

    public function proposedAnnualBudgetStudentsHostelStore(Request $request)
    {
        $pabsh_no = DB::table('annual_budget_std_hostel')->max('id');

        if ($pabsh_no == null) {
            $pabsh_no = 1;
        } else {
            $pabsh_no = $pabsh_no + 1;
        }

        $rules = [
            "date" => 'required',
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'date.required' => 'The date field is required.',
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The field is required.',
            'institute_code.required' => 'The field is required.',
            'budget_type.required' => 'The field is required.',
            'budget_group_acc.required' => 'The field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_std_hostel')
            ->where('budget_year', $request->budget_year)
            ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
            // ->where('pabvp_no', $request->pabvp_no)
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where('budget_type', $request->budget_type)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetstudentshostel-create')->with('error', 'PABSH Already Exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
        } else {

            $pabsh_id = DB::table('annual_budget_std_hostel')->insertGetId([
                // 'pabvp_no' => $pabst_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('annual_budget_std_hostel_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                // if (isset($request->department_code)) {
                //     $depart = $request->department_code;
                // } else {
                //     $depart = null;
                // }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['fee_type'])) {

                    DB::table('annual_budget_std_hostel_items')->insert([
                        'id' => $new_id,
                        'pabsh_id' => $pabsh_id,
                        // 'department_id' => $request->department_code,
                        'fee_type' => $item['fee_type'],
                        'total_no_of_beds' => $item['total_no_of_beds'],
                        'per_month' => $item['per_month'],
                        'no_of_exist_std' => $item['no_of_exist_std'],
                        'no_of_new_intake' => $item['no_of_new_intake'],
                        'total_no_of_std' => $item['total_no_of_std'],
                        'budget_income_exist_std' => $item['budget_income_exist_std'],
                        'budget_income_new_std' => $item['budget_income_new_std'],
                        'total_budget_income' => $item['total_budget_income'],
                        'budget_month' => $item['budget_month'],
                        'budget_income' => $item['budget_income'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Student Hostel Created'
            ]);
        }
    }

    public function proposedAnnualBudgetStudentsHostelPdf($id)
    {
        $pabsh = DB::table('annual_budget_std_hostel as pabsh')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabsh.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabsh.institute_code')
            ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'pabsh.budget_group_acc')
            ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'pabsh.budget_type')
            ->where('pabsh.id', $id)
            ->select('pabsh.*', 'pabsh.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'pabsh.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
            ->get();

        foreach ($pabsh as $key => $item) {
            $items = DB::table('annual_budget_std_hostel_items as pabshi')
                // ->join('acc_department as ad', 'ad.department_code', '=', 'pabshi.department_id')
                ->where('pabshi.pabsh_id', $id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $pabsh[$key]->items = $items->toArray();
        }

        $pabsh[0]->emp_name = Auth::user()->emp_name;
        $pabsh[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'pabsh' => $pabsh[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_hostel.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Students Hostel.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_hostel.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_students_transport.pdf');
    }



    // //Proposed Annual Budget For Students Hostel Fee Income
    // public function proposedAnnualBudgetStudentsHostelCreate(Request $request)
    // {
    //     try {
    //         $pabsh = DB::table('annual_budget_std_hostel')->where('status', 'Active')->get();

    //         $pabsh_list = DB::table('annual_budget_std_hostel_items')->where('status', 'Active')->get();

    //         $pabsh_no = DB::table('annual_budget_std_hostel')->max('id');

    //         if ($pabsh_no == null) {
    //             $pabsh_no = 1;
    //         } else {
    //             $pabsh_no = $pabsh_no + 1;
    //         }

    //         $companies = DB::table('acc_companies')->select('*')->get();
    //         $payrolls = DB::table('payroll_history')->select('*')->get();
    //         $employees = DB::table('employees')->where('emp_status', 'Active')->get();
    //         $institutes = DB::table('acc_institute')->select('*')->get();
    //         $projects = DB::table('acc_operating_units')->select('*')->get();
    //         $institutes = DB::table('acc_institute')->select('*')->get();
    //         $faculties = DB::table('acc_faculties')->select('*')->get();
    //         $department = DB::table('acc_department')->select('*')->get();
    //         $designations = DB::table('emp_designation')->get();
    //         $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
    //         $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();
    //         $years = DB::table('acc_financial_year')->where('status', 'Active')->get();
    //         $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

    //         $items = DB::table('acc_items')
    //             ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //             ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
    //             ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
    //             // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
    //             ->get();

    //         return view(
    //             'accounts.finance.annual_budget.proposed_annual_budget_students_hostel.create',
    //             compact(
    //                 'companies',
    //                 'projects',
    //                 'institutes',
    //                 'faculties',
    //                 'department',
    //                 'budget_account_type',
    //                 'budget_group_accounts',
    //                 'employees',
    //                 'designations',
    //                 'payrolls',
    //                 'items',
    //                 'pabsh_no',
    //                 'pabsh_list',
    //                 'pabsh',
    //                 'years'
    //             )
    //         );
    //     } catch (Exception $e) {
    //         return response()->json('exception/error');
    //     }
    // }

    // public function proposedAnnualBudgetStudentsHostel_getstds(Request $request)
    // {
    //     $selectedinstituteCode = $request->input('institute_code');

    //     $institute = $request->input('institute_code');
    //     $departmet = $request->input('department_code');

    //     $institute = DB::table('acc_institute')->where('institute_code', $selectedinstituteCode)->first();
    //     $facultyCode = $institute ? $institute->faculty_code : null;
    //     $projectCode = $institute ? $institute->project_code : null;

    //     $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
    //     $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

    //     $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
    //     $projectOld = $project ? $project->old_project_id : null;

    //     // $students = DB::table('students_enrollment_report')->where('project_id', $projectOld)->where('faculty_id', $facultyOld)->where('status', 'Active')->get();
    //     // $students = DB::select("select
    //     //     transport_station_id,
    //     //     (select transport_station
    //     //         from transport_station
    //     //         where transport_station_id = a.transport_station_id) as station,
    //     //     (select fee_amount
    //     //         from transport_station
    //     //         where transport_station_id = a.transport_station_id) as fee_amount,
    //     //     count(*) as student_count
    //     // from students_enrollment_report a
    //     // where transport_status = 'Active'
    //     //     and transport_station_id is not null
    //     //     and project_id = '" . $projectOld . "'
    //     // group by transport_station_id
    //     // order by transport_station_id");

    //     if ($departmet == "80029") {
    //         $hostel_id = 1;
    //     } elseif ($departmet == "80030") {
    //         $hostel_id = 2;
    //     } else {
    //         $hostel_id = 0;
    //     }
    //     $student = DB::table('students_enrollment_report')
    //         ->select('project_id', 'hostel_id', DB::raw('count(*) as count'))
    //         ->where('hostel_status', 'Active')
    //         ->where('project_id', $projectOld)
    //         ->where('hostel_id', $hostel_id)
    //         ->groupBy('project_id', 'hostel_id')
    //         ->get();

    //     $result = DB::select(DB::raw("
    //     SELECT AMOUNT
    //     FROM (
    //         SELECT AMOUNT
    //         FROM STUDENT_HOSTEL_MONTHLY_PACKAGE
    //         WHERE AMOUNT IN (
    //             SELECT AMOUNT
    //             FROM STUDENT_HOSTEL_MONTHLY_PACKAGE
    //             GROUP BY AMOUNT
    //             HAVING COUNT(*) > 1
    //         )
    //     )
    //     WHERE ROWNUM = 1
    //     "));

    //     $rowsHtml = '';
    //     $total_stds = 0;
    //     $total_fee = 0;

    //     // foreach ($students as $index => $student) {

    //     //     $total_stds += $student->fee_amount;
    //     //     $total_fee += $student->student_count;

    //     if (isset($student[0]->count)) {
    //         $total_std = $student[0]->count;
    //     } else {
    //         $total_std = 0;
    //     }

    //     if (isset($result[0]->amount)) {
    //         $per_month_amount = $result[0]->amount;
    //     } else {
    //         $per_month_amount = 0;
    //     }

    //     $index = 1;
    //     $new_intake_c = 500 - $total_std;
    //     $rowsHtml .= "<tr data-id=\"{$index}\">
    //                     <td style=\"text-align:center;padding: 18px;\">
    //                         <input type=\"checkbox\" class=\"deleteRowbyCheckbox\">
    //                     </td>
    //                     <td align=\"center\" id=\"list_items_code\">
    //                         <input type=\"text\" name=\"items[{$index}][fee_type]\" id=\"fee_type_{$index}\" value=\"Rooms\" row_index=\"{$index}\" class=\"expened-text fee_type\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][total_no_of_beds]\" value=\"500\" id=\"total_no_of_beds_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_beds\">
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][per_month]\" id=\"routes_rate_per_month_{$index}\" value=\"{$per_month_amount}\" row_index=\"{$index}\" class=\"expened-text routes_rate_per_month\">
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][no_of_exist_std]\" id=\"no_of_exist_std_{$index}\" value=\"{$total_std}\" row_index=\"{$index}\" class=\"expened-text no_of_exist_std\" required>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][no_of_new_intake]\" id=\"no_of_new_intake_{$index}\" value=\"{$new_intake_c}\" row_index=\"{$index}\" class=\"expened-text no_of_new_intake\" required>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][total_no_of_std]\" id=\"total_no_of_std_{$index}\" row_index=\"{$index}\" class=\"expened-text total_no_of_std\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][budget_income_exist_std]\" id=\"budget_income_exist_std_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income_exist_std\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][budget_income_new_std]\" id=\"budget_income_new_std_{$index}\" class=\"expened-text budget_income_new_std\" row_index=\"{$index}\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"number\" name=\"items[{$index}][total_budget_income]\" id=\"total_budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text total_budget_income\" readonly>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"text\" name=\"items[{$index}][budget_month]\" id=\"budget_month_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_month\" required>
    //                     </td>
    //                     <td align=\"center\">
    //                         <input type=\"text\" name=\"items[{$index}][budget_income]\" id=\"budget_income_{$index}\" row_index=\"{$index}\" class=\"expened-text budget_income\" readonly>
    //                     </td>
    //                 </tr>";
    //     // }

    //     return response()->json(['html' => $rowsHtml, 'total_stds' => $total_stds, 'total_fee' => $total_fee]);
    // }

    // public function proposedAnnualBudgetStudentsHostelStore(Request $request)
    // {
    //     // dd($request->all());
    //     $pabsh_no = DB::table('annual_budget_std_hostel')->max('id');

    //     if ($pabsh_no == null) {
    //         $pabsh_no = 1;
    //     } else {
    //         $pabsh_no = $pabsh_no + 1;
    //     }

    //     $rules = [
    //         "date" => 'required',
    //         'budget_year' => 'required',
    //         'company_code' => 'required',
    //         'institute_code' => 'required',
    //         'budget_type' => 'required',
    //         'budget_group_acc' => 'required',
    //     ];

    //     $messages = [
    //         'date.required' => 'The date field is required.',
    //         'budget_year.required' => 'The budget year field is required.',
    //         'company_code.required' => 'The field is required.',
    //         'institute_code.required' => 'The field is required.',
    //         'budget_type.required' => 'The field is required.',
    //         'budget_group_acc.required' => 'The field is required.',
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);

    //     if ($validator->fails()) {

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->withErrors($validator);
    //     }

    //     $check_duplicate = DB::table('annual_budget_std_hostel')
    //         ->where('budget_year', $request->budget_year)
    //         ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
    //         // ->where('pabvp_no', $request->pabvp_no)
    //         ->where('company_code', $request->company_code)
    //         ->where('department_code', $request->department_code)
    //         ->where('institute_code', $request->institute_code)
    //         ->where('budget_type', $request->budget_type)
    //         ->where('budget_group_acc', $request->budget_group_acc)
    //         ->count() > 0;

    //     if ($check_duplicate == true) {

    //         return redirect()->route('proposedannualbudgetstudentshostel-create')->with('error', 'PABSH Already exists');
    //         // return redirect()
    //         //     ->back()
    //         //     ->withInput()
    //         //     ->withErrors($error);
    //     } else {

    //         $pabsh_id = DB::table('annual_budget_std_hostel')->insertGetId([
    //             // 'pabvp_no' => $pabst_no,
    //             'budget_year' => $request->budget_year,
    //             'date' => date('Y-m-d', strtotime($request->date)),
    //             'company_code' => $request->company_code,
    //             'department_code' => $request->department_code,
    //             'institute_code' => $request->institute_code,
    //             'budget_type' => $request->budget_type,
    //             'budget_group_acc' => $request->budget_group_acc,
    //             // 'budget_item' => $request->budget_item,
    //             'created_at' => date('Y-m-d'),
    //             'created_by' => auth()->user()->emp_id,
    //         ]);

    //         $table_id = DB::table('annual_budget_std_hostel_items')->max('id');
    //         $new_id = $table_id + 1;

    //         foreach ($request->items as $index => $item) {
    //             $depart = '';
    //             $budget_group_acc = '';

    //             // if (isset($request->department_code)) {
    //             //     $depart = $request->department_code;
    //             // } else {
    //             //     $depart = null;
    //             // }

    //             if (isset($request->budget_group_acc)) {
    //                 $budget_group_acc = $request->budget_group_acc;
    //             } else {
    //                 $budget_group_acc = null;
    //             }

    //             if (isset($item['fee_type'])) {

    //                 DB::table('annual_budget_std_hostel_items')->insert([
    //                     'id' => $new_id,
    //                     'pabsh_id' => $pabsh_id,
    //                     // 'department_id' => $request->department_code,
    //                     'fee_type' => $item['fee_type'],
    //                     'total_no_of_beds' => $item['total_no_of_beds'],
    //                     'per_month' => $item['per_month'],
    //                     'no_of_exist_std' => $item['no_of_exist_std'],
    //                     'no_of_new_intake' => $item['no_of_new_intake'],
    //                     'total_no_of_std' => $item['total_no_of_std'],
    //                     'budget_income_exist_std' => $item['budget_income_exist_std'],
    //                     'budget_income_new_std' => $item['budget_income_new_std'],
    //                     'total_budget_income' => $item['total_budget_income'],
    //                     'budget_month' => $item['budget_month'],
    //                     'budget_income' => $item['budget_income'],
    //                     'created_at' => date('Y-m-d'),
    //                     'created_by' => auth()->user()->emp_id
    //                 ]);

    //                 $new_id++;
    //             }
    //         }

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Proposed Annual Budget Student Hostel Created'
    //         ]);
    //         // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
    //     }
    // }

    // public function proposedAnnualBudgetStudentsHostelPdf($id)
    // {
    //     $pabsh = DB::table('annual_budget_std_hostel as pabsh')
    //         ->join('acc_companies as ac', 'ac.company_code', '=', 'pabsh.company_code')
    //         ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabsh.institute_code')
    //         ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'pabsh.budget_group_acc')
    //         ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'pabsh.budget_type')
    //         ->where('pabsh.id', $id)
    //         ->select('pabsh.*', 'pabsh.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'pabsh.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
    //         ->get();

    //     // dd($pabst);

    //     foreach ($pabsh as $key => $item) {
    //         $items = DB::table('annual_budget_std_hostel_items as pabshi')
    //             // ->join('acc_department as ad', 'ad.department_code', '=', 'pabshi.department_id')
    //             ->where('pabshi.pabsh_id', $id)
    //             ->get();

    //         // dd($items);

    //         // Convert the $items collection to an array and assign it to a new property
    //         $pabsh[$key]->items = $items->toArray();
    //     }

    //     $pabsh[0]->emp_name = Auth::user()->emp_name;
    //     $pabsh[0]->emp_id = Auth::user()->emp_id;

    //     $data = [
    //         'pabsh' => $pabsh[0]
    //     ];

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_students_hostel.pdf', $data)->setPaper('a4', 'landscape');

    //     return $pdf->stream('proposed_annual_budget_students_transport.pdf');
    // }





    // Proposed Annual Budget Vacant
    public function proposedAnnualBudgetVacantCreate(Request $request)
    {
        try {
            $years = DB::table('acc_financial_year')
                ->where('status', 'Active')
                ->orderBy('id', 'desc')
                ->get();

            $pab_no = DB::table('proposed_annual_budget')->select('*')->get();

            $pabvp_no = DB::table('proposed_annual_budget_vacant')->max('id');

            if ($pabvp_no == null) {
                $pabvp_no = 1;
            } else {
                $pabvp_no = $pabvp_no + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();

                $department = DB::table('acc_department')->select('*')->get();
                $pabvp = DB::table('proposed_annual_budget_vacant')->where('status', 'Active')->orderby('department_code', 'asc')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();

                $department = DB::table('acc_department')->whereIn('department_code', $get_emp_department)->select('*')->get();
                $pabvp = DB::table('proposed_annual_budget_vacant as a')->where('status', 'Active')
                    ->when(!empty($get_emp_department) && empty($get_emp_institute), function ($query) use ($get_emp_department) {
                        $query->whereIn('a.department_code', $get_emp_department);
                    })
                    ->when(!empty($get_emp_institute) && empty($get_emp_department), function ($query) use ($get_emp_institute) {
                        $query->whereIn('a.institute_code', $get_emp_institute);
                    })
                    ->when(!empty($get_emp_institute) && !empty($get_emp_department), function ($query) use ($get_emp_institute, $get_emp_department) {
                        $query->where(function ($q) use ($get_emp_institute, $get_emp_department) {
                            $q->where(function ($sub) use ($get_emp_institute, $get_emp_department) {
                                $sub->whereIn('a.department_code', $get_emp_department)
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_institute) {
                                $sub->whereNull('a.department_code')
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_department) {
                                $sub->whereNull('a.institute_code')
                                    ->whereIn('a.department_code', $get_emp_department);
                            });
                        });
                    })
                    ->orderby('department_code', 'asc')->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->where('budget_acc_type_code', 'BGAT0002')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->where('budget_group_acc_code', 'BGOE0042')->select('*')->get();
            $desig = DB::table('designations_all')->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_vacant.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'pab_no',
                    'pabvp_no',
                    'pabvp',
                    'employees',
                    'designations',
                    'desig',
                    'payrolls',
                    'items',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetVacantEdit($id)
    {
        try {
            $department = DB::table('acc_department')->select('*')->get();
            $desig = DB::table('designations_all')->get();

            $pabvp = DB::table('proposed_annual_budget_vacant')->where('status', 'Active')->orderby('department_code', 'asc')->get();

            $pabvi = DB::table('proposed_annual_budget_vacant_items')->where('pabvp_id', $id)->where('status', 'Active')->get();
        } catch (Exception $e) {
            return response()->json('exception/error');
        }

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_vacant.edit',
            compact(
                'department',
                'desig',
                'pabvp',
                'pabvi',
            )
        );
    }

    public function proposedAnnualBudgetVacantUpdate(Request $request, $pabvp_id)
    {
        $table_id = DB::table('proposed_annual_budget_vacant_items')->max('id');
        $new_id = $table_id + 1;

        $table_id_2 = DB::table('proposed_annual_budget_vacant_items_proposed')->max('id');
        $new_id_2 = $table_id_2 + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['pob_id'])) {

                    if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {
                        // Fetch the updated row
                        $updated = DB::table('proposed_annual_budget_vacant_items')
                            ->where('id', $item['pob_id'])
                            ->first();

                        if ($updated) {
                            $insertData = (array) $updated;
                            $insertData['id'] = $new_id_2;
                            $insertData['created_at'] = now();
                            $insertData['created_by'] = auth()->user()->emp_id;

                            DB::table('proposed_annual_budget_vacant_items_proposed')->insert($insertData);
                        }
                    }


                    DB::table('proposed_annual_budget_vacant_items')
                        ->where('id', $item['pob_id'])
                        ->update([
                            'department_id' => $request->department_id ?? $item['department_id'],
                            'required_position' => $item['required_position'],
                            'grade' => $item['grade'],
                            'nature_position' => $item['nature_position'],
                            'month_salary' => $item['month_salary'],
                            'no_of_position' => $item['no_of_position'],
                            'no_of_budget' => $item['budget_month'],
                            'total_annua_budget' => $item['total_annual_budget'],
                            'remarks' => $item['remarks'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {

                    if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {

                        DB::table('proposed_annual_budget_vacant_items_proposed')->insert([
                            'id' => $new_id_2,
                            'pabvp_id' => $request->parent_id,
                            'department_id' => $request->department_id ?? $item['department_id'],
                            'required_position' => $item['required_position'],
                            'grade' => $item['grade'],
                            'nature_position' => $item['nature_position'],
                            'month_salary' => $item['month_salary'],
                            'no_of_position' => $item['no_of_position'],
                            'no_of_budget' => $item['budget_month'],
                            'total_annua_budget' => $item['total_annual_budget'],
                            'remarks' => $item['remarks'],
                            'created_at' => date('Y-m-d'),
                            'created_by' => auth()->user()->emp_id,
                        ]);
                    }



                    DB::table('proposed_annual_budget_vacant_items')->insert([
                        'id' => $new_id,
                        'pabvp_id' => $request->parent_id,
                        'department_id' => $request->department_id ?? $item['department_id'],
                        'required_position' => $item['required_position'],
                        'grade' => $item['grade'],
                        'nature_position' => $item['nature_position'],
                        'month_salary' => $item['month_salary'],
                        'no_of_position' => $item['no_of_position'],
                        'no_of_budget' => $item['budget_month'],
                        'total_annua_budget' => $item['total_annual_budget'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }

                $new_id++;
                $new_id_2++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget Vacant Position Updated'
        ]);
    }

    public function proposedAnnualBudgetVacantDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('proposed_annual_budget_vacant_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'vacant Rows deleted successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }

    public function proposedAnnualBudgetVacantStore(Request $request)
    {
        $pabvp_no = DB::table('proposed_annual_budget_vacant')->max('pabvp_no');

        if ($pabvp_no == null) {
            $pabvp_no = 1;
        } else {
            $pabvp_no = $pabvp_no + 1;
        }

        $rules = [
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The company field is required.',
            'institute_code.required' => 'The company field is required.',
            'budget_type.required' => 'The project field is required.',
            'budget_group_acc.required' => 'The items field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('proposed_annual_budget_vacant')
            ->where('budget_year', $request->budget_year)
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where(function ($query) use ($request) {
                $query->where('department_code', $request->department_code)
                    ->orWhere('institute_code', $request->institute_code);
            })
            ->count() > 0;
        // ->where('budget_type', $request->budget_type)
        // ->where('budget_group_acc', $request->budget_group_acc)

        if ($check_duplicate == true) {

            return response()->json([
                'status' => 'error',
                'message' => 'Already Exist'
            ]);
        } else {

            $pabvp_id = DB::table('proposed_annual_budget_vacant')->insertGetId([
                'pabvp_no' => $pabvp_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('proposed_annual_budget_vacant_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                if (isset($request->department_code)) {
                    $depart = $request->department_code;
                } else {
                    $depart = null;
                }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['total_annual_budget'])) {

                    DB::table('proposed_annual_budget_vacant_items')->insert([
                        'id' => $new_id,
                        'pabvp_id' => $pabvp_id,
                        'department_id' => $request->department_id ? $request->department_id : $item['department_id'],
                        'required_position' => $item['required_position'],
                        'grade' => $item['grade'],
                        'nature_position' => $item['nature_position'],
                        'month_salary' => $item['month_salary'],
                        'no_of_position' => $item['no_of_position'],
                        'no_of_budget' => $item['budget_month'],
                        'total_annua_budget' => $item['total_annual_budget'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Proposed Annual Budget Vacant Position Created'
            ]);
            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }

    public function proposedAnnualBudgetVacantPdf($id)
    {
        $pabvp = DB::table('proposed_annual_budget_vacant as pabvp')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabvp.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabvp.institute_code')
            ->where('pabvp.id', $id)
            ->select('pabvp.*', 'pabvp.id as id', 'ac.company_name', 'ai.institute_name')
            ->get();

        foreach ($pabvp as $key => $item) {
            $items = DB::table('proposed_annual_budget_vacant_items as pabvi')
                ->join('acc_department as ad', 'ad.department_code', '=', 'pabvi.department_id')
                ->where('pabvi.pabvp_id', $id)
                ->where('pabvi.nature_position', 'Non Teaching')
                ->orderby('grade', 'desc')
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $pabvp[$key]->items = $items->toArray();
        }

        $pabvp[0]->emp_name = Auth::user()->emp_name;
        $pabvp[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'pabvp' => $pabvp[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_vacant.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Vacant.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_vacant.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_vacant.pdf');
    }






    //Proposed Annual Budget For Other Income

    public function proposedAnnualBudgetOtherIncomeCreate(Request $request)
    {
        try {
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();

            $pab_no = DB::table('proposed_annual_budget')->select('*')->get();

            $paboi_id = DB::table('annual_budget_other_income')->max('id');

            if ($paboi_id == null) {
                $paboi_id = 1;
            } else {
                $paboi_id = $paboi_id + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            // $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899, 1005211])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();
                $paboi_proposed = DB::table('annual_budget_other_income')->where('status', 'proposed')->get();
                $paboi_draft = DB::table('annual_budget_other_income')->where('status', 'draft')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();

                $paboi_proposed = DB::table('annual_budget_other_income')->where('status', 'proposed')->whereIn('institute_code', $get_emp_institute)->orwhereIn('department_id', $get_emp_department)->get();
                $paboi_draft = DB::table('annual_budget_other_income')->where('status', 'draft')->whereIn('institute_code', $get_emp_institute)->orwhereIn('department_id', $get_emp_department)->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $department = DB::table('acc_department')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->where('budget_acc_type_code', 'BGAT0005')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_other_income.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'pab_no',
                    'paboi_id',
                    'paboi_proposed',
                    'paboi_draft',
                    'employees',
                    'designations',
                    'payrolls',
                    'items',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetOtherIncomeEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $paboi = DB::table('annual_budget_other_income')->where('status', 'Active')->orderby('department_id', 'asc')->get();

        $paboii = DB::table('annual_budget_other_income_items')->where('paboi_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        $items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_other_income.edit',
            compact(
                'department',
                'paboi',
                'paboii',
                'design',
                'items',
            )
        );
    }

    public function proposedAnnualBudgetOtherIncomeSubmit($id)
    {
        // Step 1: Fetch original parent and child data
        $paboi = DB::table('annual_budget_other_income')->where('id', $id)->first();

        $paboi_items = DB::table('annual_budget_other_income_items')
            ->where('paboi_id', $id)
            ->get();

        // Step 2: Insert a new annual_budget_other_income (with changes)
        $new_paboi_id = DB::table('annual_budget_other_income')->insertGetId([
            'budget_year' => $paboi->budget_year,
            'date' => $paboi->date,
            'company_code' => $paboi->company_code,
            'department_id' => $paboi->department_id,
            'institute_code' => $paboi->institute_code,
            'budget_type' => $paboi->budget_type,
            'budget_group_acc' => $paboi->budget_group_acc,
            'budget_item' => $paboi->budget_item,
            'status' => 'draft',
            'edit_status' => 'false',
            'created_at' => now(),
            'created_by' => auth()->user()->emp_id,
        ]);

        // Step 3: Insert copied items under the new parent record
        foreach ($paboi_items as $item) {
            DB::table('annual_budget_other_income_items')->insert([
                'paboi_id' => $new_paboi_id,
                'department_id' => $item->department_id,
                'item_code' => $item->item_code,
                'item_quantity' => $item->item_quantity,
                'item_rate' => $item->item_rate,
                'actual_income' => $item->actual_income,
                'quantity' => $item->quantity,
                'rate' => $item->rate,
                'budget_income' => $item->budget_income,
                'remarks' => $item->remarks,
                'created_at' => now(),
                'created_by' => auth()->user()->emp_id,
            ]);
        }

        $paboi = DB::table('annual_budget_other_income')->where('id', $id)->update(['edit_status' => 'false']);

        // Step 4: Redirect back with success message
        return redirect()->back()->with('success', 'Budget Submitted Successfully.');
    }


    public function proposedAnnualBudgetOtherIncomeStore(Request $request)
    {
        // dd($request->all());
        // $pabvp_id = DB::table('annual_budget_other_income')->max('id');

        // if ($pabvp_id == null) {
        //     $pabvp_id = 1;
        // } else {
        //     $pabvp_id = $pabvp_id + 1;
        // }

        $rules = [
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The company field is required.',
            'institute_code.required' => 'The company field is required.',
            'budget_type.required' => 'The project field is required.',
            'budget_group_acc.required' => 'The items field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_other_income')
            ->where('budget_year', $request->budget_year)
            ->where('company_code', $request->company_code)
            ->where(function ($query) use ($request) {
                $query->where('department_id', $request->department_id)
                    ->orWhere('institute_code', $request->institute_code);
            })
            ->where('budget_type', $request->budget_type)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetotherincome-create')->with('error', 'PABOI Already Exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
        } else {

            $paboi_id = DB::table('annual_budget_other_income')->insertGetId([
                // 'pabvp_no' => $pabvp_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_id' => $request->department_id,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                'budget_item' => $request->budget_item,
                'status' => 'proposed',
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            // $table_id = DB::table('annual_budget_other_income_items')->max('id');
            // $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                if (isset($request->department_id)) {
                    $depart = $request->department_id;
                } else {
                    $depart = $item['department_id'];
                }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['item_code'])) {

                    DB::table('annual_budget_other_income_items')->insert([
                        // 'id' => $new_id,
                        'paboi_id' => $paboi_id,
                        'department_id' => $depart,
                        'item_code' => $item['item_code'],
                        'item_quantity' => $item['item_quantity'],
                        'item_rate' => $item['item_rate'],
                        'actual_income' => $item['actual_income'],
                        'quantity' => $item['quantity'],
                        'rate' => $item['rate'],
                        'budget_income' => $item['budget_income'],
                        'remarks' => $item['remarks'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);

                    // $new_id++;
                }
                // dd(isset($item['item_code']));
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Other Income Created'
            ]);
        }
    }


    public function proposedAnnualBudgetOtherIncomeApproval(Request $request)
    {
        $id = $request->input('id');
        $approval = $request->input('approval');

        $item = DB::table('annual_budget_other_income')->where('id', $id)->first();
        if ($item) {
            DB::table('annual_budget_other_income')
                ->where('id', $id)
                ->update(['approval' => $approval]);

            $message = $approval ? 'Proposed Annual Budget Other Income Approved Successfully.' : 'Proposed Annual Budget Other Income Disapproved Successfully.';

            return response()->json(['message' => $message]);
        }

        return response()->json(['status' => 'error', 'message' => 'Item not found'], 404);
    }


    public function proposedAnnualBudgetOtherIncomePdf($id)
    {
        $paboi = DB::table('annual_budget_other_income as paboi')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'paboi.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'paboi.institute_code')
            ->select('paboi.*', 'ac.company_name', 'ai.institute_name')
            ->where('paboi.id', $id)
            ->first();

        $paboi_list = DB::select("SELECT
            (SELECT max(department_name) FROM acc_department WHERE department_code=a.department_id) AS department,
            (SELECT max(item) FROM acc_items WHERE item_code=a.item_code) AS item,
            paboi_id,department_id,item_code,item_quantity,item_rate,actual_income,quantity,rate,budget_income,remarks,status
            FROM annual_budget_other_income_items a
            WHERE paboi_id='" . $id . "'
            ORDER BY id asc");

        $data = [
            'paboi' => $paboi,
            'paboi_list' => $paboi_list
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_income.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Other Income.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_income.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_other_income.pdf');
    }




    //  //Proposed Annual Budget For Other Fee Income

    public function proposedAnnualBudgetOtherFeeIncomeCreate(Request $request)
    {
        try {
            $pabofi_list = DB::table('annual_budget_other_fee_income_items')->where('status', 'Active')->get();

            $pabofi_no = DB::table('annual_budget_other_fee_income')->max('id');

            if ($pabofi_no == null) {
                $pabofi_no = 1;
            } else {
                $pabofi_no = $pabofi_no + 1;
            }

            $companies = DB::table('acc_companies')->select('*')->get();
            $payrolls = DB::table('payroll_history')->select('*')->get();
            $employees = DB::table('employees')->where('emp_status', 'Active')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            // $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899, 1005211])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();
                $pabofi = DB::table('annual_budget_other_fee_income')->where('status', 'Active')->get();
            } else {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();

                $pabofi = DB::table('annual_budget_other_fee_income as a')
                    ->where('status', 'Active')
                    ->when(!empty($get_emp_department) && empty($get_emp_institute), function ($query) use ($get_emp_department) {
                        $query->whereIn('a.department_code', $get_emp_department);
                    })
                    ->when(!empty($get_emp_institute) && empty($get_emp_department), function ($query) use ($get_emp_institute) {
                        $query->whereIn('a.institute_code', $get_emp_institute);
                    })
                    ->when(!empty($get_emp_institute) && !empty($get_emp_department), function ($query) use ($get_emp_institute, $get_emp_department) {
                        $query->where(function ($q) use ($get_emp_institute, $get_emp_department) {
                            $q->where(function ($sub) use ($get_emp_institute, $get_emp_department) {
                                $sub->whereIn('a.department_code', $get_emp_department)
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_institute) {
                                $sub->whereNull('a.department_code')
                                    ->whereIn('a.institute_code', $get_emp_institute);
                            })->orWhere(function ($sub) use ($get_emp_department) {
                                $sub->whereNull('a.institute_code')
                                    ->whereIn('a.department_code', $get_emp_department);
                            });
                        });
                    })
                    ->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $department = DB::table('acc_department')->select('*')->get();
            $designations = DB::table('emp_designation')->get();
            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->where('budget_acc_type_code', 'BGAT0001')->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->where('budget_acc_type_code', 'BGGA0099')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
            $students = DB::table('students_enrollment_report')->where('status', 'Active')->get();

            $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
                ->select('sub_gl_acc', 'sub_gl_acc_code')
                ->whereIn('gl_acc', function ($query) {
                    $query->select('gl_acc_code')
                        ->from('acc_gl_accounts')
                        ->where('group_acc_is_bs', 401003);
                })
                ->whereIn('sub_gl_acc_code', ['40037', '400038', '400041', '400048', '400050', '400057', '450029'])->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget_other_fee_income.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'employees',
                    'designations',
                    'sub_gl_accounts',
                    'payrolls',
                    'items',
                    'pabofi_no',
                    'pabofi_list',
                    'pabofi',
                    'years'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetOtherFeeIncomeEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $pabofi = DB::table('annual_budget_other_fee_income')->where('status', 'Active')->orderby('department_code', 'asc')->get();

        $pabofii = DB::table('annual_budget_other_fee_income_items')->where('pabofi_id', $id)->where('status', 'Active')->get();

        $design = DB::table('designations_all')->get();

        $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
            ->select('sub_gl_acc', 'sub_gl_acc_code')
            ->whereIn('gl_acc', function ($query) {
                $query->select('gl_acc_code')
                    ->from('acc_gl_accounts')
                    ->where('group_acc_is_bs', 401003);
            })->get();

        $items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_other_fee_income.edit',
            compact(
                'department',
                'sub_gl_accounts',
                'pabofi',
                'pabofii',
                'design',
                'items',
            )
        );
    }

    public function proposedAnnualBudgetOtherFeeIncomeUpdate(Request $request, $pabofi_id)
    {
        $table_id = DB::table('annual_budget_other_fee_income_items')->max('id');
        $new_id = $table_id + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['pabofi_id'])) {
                    DB::table('annual_budget_other_fee_income_items')
                        ->where('id', $item['pabofi_id'])
                        ->update([
                            'no_of_std' => $item['no_of_std'],
                            'per_std_rates' => $item['per_std_rates'],
                            'budget_income' => $item['budget_income'],
                            'other_fee_items' => $item['other_fee_items'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {
                    DB::table('annual_budget_other_fee_income_items')->insert([
                        'id' => $new_id,
                        'pabofi_id' => $request->parent_id,
                        'no_of_std' => $item['no_of_std'],
                        'per_std_rates' => $item['per_std_rates'],
                        'budget_income' => $item['budget_income'],
                        'other_fee_items' => $item['other_fee_items'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget For Other Fee Income Updated'
        ]);
    }

    public function proposedAnnualBudgetOtherFeeIncomeDeleterow(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids && is_array($ids)) {
            // Assuming you have a model called RowModel
            DB::table('annual_budget_other_fee_income_items')->whereIn('id', $ids)->delete();

            return response()->json(['success' => 'Other Fee Income Rows deleted successfully']);
        }

        return response()->json(['error' => 'Invalid input'], 400);
    }

    public function proposedAnnualBudgetOtherFeeIncomeStore(Request $request)
    {
        $pabofi_no = DB::table('annual_budget_other_fee_income')->max('id');

        if ($pabofi_no == null) {
            $pabofi_no = 1;
        } else {
            $pabofi_no = $pabofi_no + 1;
        }

        $rules = [
            "date" => 'required',
            'budget_year' => 'required',
            'company_code' => 'required',
            'institute_code' => 'required',
            'budget_type' => 'required',
            'budget_group_acc' => 'required',
        ];

        $messages = [
            'date.required' => 'The date field is required.',
            'budget_year.required' => 'The budget year field is required.',
            'company_code.required' => 'The field is required.',
            'institute_code.required' => 'The field is required.',
            'budget_type.required' => 'The field is required.',
            'budget_group_acc.required' => 'The field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('annual_budget_other_fee_income')
            ->where('budget_year', $request->budget_year)
            ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
            // ->where('pabvp_no', $request->pabvp_no)
            ->where('company_code', $request->company_code)
            ->where('department_code', $request->department_code)
            ->where('institute_code', $request->institute_code)
            ->where('budget_type', $request->budget_type)
            ->where('budget_group_acc', $request->budget_group_acc)
            ->count() > 0;

        if ($check_duplicate == true) {

            return redirect()->route('proposedannualbudgetotherfeeincome-create')->with('error', 'PABSOFI Already Exists');
            // return redirect()
            //     ->back()
            //     ->withInput()
            //     ->withErrors($error);
        } else {

            $pabofi_id = DB::table('annual_budget_other_fee_income')->insertGetId([
                'id' => $pabofi_no,
                'budget_year' => $request->budget_year,
                'date' => date('Y-m-d', strtotime($request->date)),
                'company_code' => $request->company_code,
                'department_code' => $request->department_code,
                'institute_code' => $request->institute_code,
                'budget_type' => $request->budget_type,
                'budget_group_acc' => $request->budget_group_acc,
                // 'budget_item' => $request->budget_item,
                'created_at' => date('Y-m-d'),
                'created_by' => auth()->user()->emp_id,
            ]);

            $table_id = DB::table('annual_budget_other_fee_income_items')->max('id');
            $new_id = $table_id + 1;

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';

                // if (isset($request->department_code)) {
                //     $depart = $request->department_code;
                // } else {
                //     $depart = null;
                // }

                if (isset($request->budget_group_acc)) {
                    $budget_group_acc = $request->budget_group_acc;
                } else {
                    $budget_group_acc = null;
                }

                if (isset($item['other_fee_income'])) {

                    DB::table('annual_budget_other_fee_income_items')->insert([
                        'id' => $new_id,
                        'pabofi_id' => $pabofi_id,
                        'other_fee_items' => $item['other_fee_income'],
                        'no_of_std' => $item['no_of_stds'],
                        'per_std_rates' => $item['per_std_rates'],
                        'budget_income' => $item['budget_income'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id
                    ]);

                    $new_id++;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Proposed Annual Budget Other Fee Income Created'
            ]);
            // return redirect()->route('proposedannualbudgetsalaries-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PABS');
        }
    }

    public function proposedAnnualBudgetOtherFeeIncomeApproval(Request $request)
    {
        $id = $request->input('id');
        $approval = $request->input('approval');

        $item = DB::table('annual_budget_other_fee_income')->where('id', $id)->first();
        if ($item) {
            DB::table('annual_budget_other_fee_income')
                ->where('id', $id)
                ->update(['approval' => $approval]);

            $message = $approval ? 'Proposed Annual Budget Other Fee Income Approved Successfully.' : 'Proposed Annual Budget Other Fee Income Disapproved Successfully.';

            return response()->json(['message' => $message]);
        }

        return response()->json(['status' => 'error', 'message' => 'Item not found'], 404);
    }

    public function proposedAnnualBudgetOtherFeeIncomePdf($id)
    {
        $pabofi = DB::table('annual_budget_other_fee_income as pabofi')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pabofi.company_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pabofi.institute_code')
            ->join('acc_budget_group_accounts as ab', 'ab.budget_group_acc_code', '=', 'pabofi.budget_group_acc')
            ->join('acc_budget_account_type as at', 'at.budget_acc_type_code', '=', 'pabofi.budget_type')
            ->where('pabofi.id', $id)
            ->select('pabofi.*', 'pabofi.id as id', 'ac.company_name', 'ai.institute_name', 'ab.budget_group_acc', 'pabofi.budget_group_acc as budget_group_acc_code', 'at.budget_acc_type')
            ->get();

        foreach ($pabofi as $key => $item) {
            $items = DB::table('annual_budget_other_fee_income_items as pabofii')
                ->join('acc_items as ai', 'ai.sub_gl_acc_code', '=', 'pabofii.other_fee_items')
                ->where('pabofii.pabofi_id', $id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $pabofi[$key]->items = $items->toArray();
        }

        $pabofi[0]->emp_name = Auth::user()->emp_name;
        $pabofi[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'pabofi' => $pabofi[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_fee_income.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Other Fee Income.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget_other_fee_income.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget_other_fee_income.pdf');
    }




    //Proposed Annual Budget
    public function proposedAnnualBudgetCreate(Request $request)
    {
        try {
            $pab_no = DB::table('proposed_annual_budget')
                ->select(DB::raw('MAX(TO_NUMBER(id)) as id'))
                ->value('id');
            if (!isset($pab_no)) {
                $pab_no = 1;
            } else {
                $pab_no = $pab_no + 1;
            }

            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_institute')->select('*')->get();

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899])) {

                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->get();

                $department = DB::table('acc_department')->select('*')->get();
            } else {
                $institutes = DB::table('acc_institute')
                    ->select('*')
                    ->whereIn('institute_code', $get_emp_institute)
                    ->get();

                $department = DB::table('acc_department')->whereIn('department_code', $get_emp_department)->select('*')->get();
            }

            $faculties = DB::table('acc_faculties')->select('*')->get();
            $budget_account_type = DB::table('acc_budget_account_type')
                ->whereIn('budget_acc_type_code', ['BDAT0003', 'BGAT0004'])
                ->select('*')
                ->get();
            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();

            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->where('acc_items.inventory_flag', 'Y')
                ->get();

            return view(
                'accounts.finance.annual_budget.proposed_annual_budget.create',
                compact(
                    'companies',
                    'projects',
                    'institutes',
                    'faculties',
                    'department',
                    'budget_account_type',
                    'budget_group_accounts',
                    'items',
                    'years',
                    'pab_no'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function proposedAnnualBudgetlisting(Request $request)
    {
        // try {
        $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;
        $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

        $get_emp_institute = DB::table('employees_institute')
            ->where('emp_id', $login_userid)
            ->pluck('institute_code')
            ->toArray();

        $get_emp_department = DB::table('employees_department')
            ->where('emp_id', $login_userid)
            ->pluck('department_code')
            ->toArray();

        if (in_array($login_userid, [1002899, 1006151])) {

            $proposed_annual_budget_list = DB::select("SELECT
            (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
            (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
            (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
            (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
            (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
            (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
            (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,edit_status,
            company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code,approval
            FROM proposed_annual_budget a where a.saved_as = 'proposed' ORDER BY id asc");
        } else {
            $instituteCodes = implode(',', array_map(function ($code) {
                return "'" . addslashes($code) . "'";
            }, $get_emp_institute));

            $departmentCodes = implode(',', array_map('intval', $get_emp_department));

            // $proposed_annual_budget_list = DB::select("
            //     SELECT 
            //         ac.company_name,
            //         ai.institute_name AS institute,
            //         ai.project_name AS project,
            //         ai.faculty_name AS faculty,
            //         ad.department_name AS department,
            //         abga.budget_group_acc,
            //         abt.budget_acc_type AS budget_type,
            //         a.company_code,
            //         a.total_amount,
            //         a.items,
            //         a.approval,
            //         a.id,
            //         a.pab_no,
            //         a.budget_year,
            //         a.project_code,
            //         a.faculty_code,
            //         a.department_code,
            //         a.institute_code,
            //         a.budget_type_code,
            //         a.edit_status,
            //         a.budget_group_acc_code
            //     FROM proposed_annual_budget a
            //     LEFT JOIN acc_companies ac ON ac.company_code = a.company_code
            //     LEFT JOIN acc_institute ai ON ai.institute_code = a.institute_code
            //     LEFT JOIN acc_department ad ON ad.department_code = a.department_code
            //     LEFT JOIN acc_budget_group_accounts abga ON abga.budget_group_acc_code = a.budget_group_acc_code
            //     LEFT JOIN acc_budget_account_type abt ON abt.budget_acc_type_code = a.budget_type_code
            //     WHERE (a.institute_code IN ($instituteCodes)
            //         OR a.department_code IN ($departmentCodes))
            //         AND a.saved_as = 'proposed'
            //         ORDER BY a.id ASC
            // ");

            $whereClause = "";

            if (!empty($departmentCodes) && empty($instituteCodes)) {
                $whereClause = "a.department_code IN ($departmentCodes)";
            } elseif (!empty($instituteCodes) && empty($departmentCodes)) {
                $whereClause = "a.institute_code IN ($instituteCodes)";
            } elseif (!empty($instituteCodes) && !empty($departmentCodes)) {
                $whereClause = "
                (
                    (a.department_code IN ($departmentCodes) AND a.institute_code IN ($instituteCodes))
                    OR
                    (a.department_code IS NULL AND a.institute_code IN ($instituteCodes))
                    OR
                    (a.institute_code IS NULL AND a.department_code IN ($departmentCodes))
                )";
            }

            // dd($departmentCodes, $instituteCodes);

            $proposed_annual_budget_list = DB::select("
                SELECT 
                    ac.company_name,
                    ai.institute_name AS institute,
                    ai.project_name AS project,
                    ai.faculty_name AS faculty,
                    ad.department_name AS department,
                    abga.budget_group_acc,
                    abt.budget_acc_type AS budget_type,
                    a.company_code,
                    a.total_amount,
                    a.items,
                    a.approval,
                    a.id,
                    a.pab_no,
                    a.budget_year,
                    a.project_code,
                    a.faculty_code,
                    a.department_code,
                    a.institute_code,
                    a.budget_type_code,
                    a.edit_status,
                    a.budget_group_acc_code
                FROM proposed_annual_budget a
                LEFT JOIN acc_companies ac ON ac.company_code = a.company_code
                LEFT JOIN acc_institute ai ON ai.institute_code = a.institute_code
                LEFT JOIN acc_department ad ON ad.department_code = a.department_code
                LEFT JOIN acc_budget_group_accounts abga ON abga.budget_group_acc_code = a.budget_group_acc_code
                LEFT JOIN acc_budget_account_type abt ON abt.budget_acc_type_code = a.budget_type_code
                WHERE $whereClause AND a.saved_as = 'proposed'
                ORDER BY a.id ASC
            ");
        }
        // $proposed_annual_budget_list = DB::table('proposed_annual_budget')->get();
        // $proposed_annual_budget_list = DB::select("SELECT
        // (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
        // (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
        // (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
        // (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
        // (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
        // (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
        // (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,
        // company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code
        // FROM proposed_annual_budget a
        // where a.institute_code=''
        // ORDER BY id asc");
        // dd($items);
        return view(
            'accounts.finance.annual_budget.proposed_annual_budget.listing',
            compact(
                'proposed_annual_budget_list',
                'years'
            )
        );
        // } catch (Exception $e) {
        //     return response()->json('exception/error');
        // }
    }


    public function proposedAnnualBudgetApproval(Request $request)
    {
        $id = $request->input('id');
        $approval = $request->input('approval');

        $item = DB::table('proposed_annual_budget')->where('id', $id)->first();
        if ($item) {
            DB::table('proposed_annual_budget')
                ->where('id', $id)
                ->update(['approval' => $approval]);

            $message = $approval ? 'Proposed Annual Budget Approved Successfully.' : 'Proposed Annual Budget Disapproved Successfully.';

            return response()->json(['message' => $message]);
        }

        return response()->json(['status' => 'error', 'message' => 'Item not found'], 404);
    }


    public function proposedAnnualBudgetDraftlisting(Request $request)
    {
        try {
            $years = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'desc')->get();
            $userprofile = session()->get('userinfo');
            $login_userid = $userprofile->emp_id;
            $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

            $institutes = DB::table('acc_institute')->select('*')->get();

            $department = DB::table('acc_department')->select('*')->get();

            $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();

            $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();

            $get_emp_institute = DB::table('employees_institute')
                ->where('emp_id', $login_userid)
                ->pluck('institute_code')
                ->toArray();

            $get_emp_department = DB::table('employees_department')
                ->where('emp_id', $login_userid)
                ->pluck('department_code')
                ->toArray();

            if (in_array($login_userid, [1002899, 1006151, 10012, 1005713, 1005359])) {

                $all_budgets = DB::select("SELECT
                (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
                (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,edit_status,
                company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,
                budget_group_acc_code,approval FROM proposed_annual_budget a ORDER BY a.budget_year, a.institute_code, 
             CASE WHEN a.saved_as = 'draft' THEN 1 ELSE 2 END");


                // Step 2: Filter in PHP — keep only one per (budget_year + institute_code)
                $final_result = [];
                $seen = [];

                foreach ($all_budgets as $row) {
                    $key = $row->budget_year . '_' . $row->institute_code;

                    if (!isset($seen[$key])) {
                        $seen[$key] = true;
                        $final_result[] = $row; // Add the draft (or proposed if draft wasn't found)
                    }
                }

                // $final_result now contains exactly what you want
                $proposed_annual_budget_list = $final_result;

                $pab_salaries_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                a.id,a.budget_year,department_code,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM proposed_annual_budget_salaries a where a.status = 'Active' ORDER BY id asc");


                $pab_vacant_salaries_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                a.id,a.budget_year,department_code,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM proposed_annual_budget_vacant a where a.status = 'Active' ORDER BY id asc");


                $pab_other_emp_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                a.id,a.budget_year,department_code,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM annual_budget_other_emp a where a.status = 'Active' ORDER BY id asc");


                $pab_hostel_income_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,
                a.id,a.budget_year,department_code,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM annual_budget_std_hostel a where a.status = 'Active' ORDER BY id asc");


                $pab_transport_income_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,
                a.id,a.budget_year,department_code,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM annual_budget_std_transport a where a.status = 'Active' ORDER BY id asc");


                $pab_other_fee_income_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                a.id,a.budget_year,department_code,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM annual_budget_other_fee_income a where a.status = 'Active' ORDER BY id asc");


                $pab_other_income_listing = DB::select("SELECT
                (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                (SELECT department_name FROM acc_department WHERE department_code=a.department_id) AS department,
                (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                a.id,a.budget_year,department_id,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                FROM annual_budget_other_income a where a.status = 'draft' ORDER BY id asc");


                // $pab_capital_and_other_opearating_listing = DB::select("SELECT
                // (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
                // (SELECT department_name FROM acc_department WHERE department_code=a.department_id) AS department,
                // (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc) AS budget_group_acc,
                // (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type) AS budget_type,edit_status,
                // a.id,a.budget_year,department_id,a.edit_status,institute_code,budget_type as budget_type_code,budget_group_acc as budget_group_acc_code
                // FROM annual_budget_other_income a where a.status != 'Active' ORDER BY id asc");

                //Shariq Bin Zaid

                // $pabs_salaries_listing = DB::table('proposed_annual_budget_salaries')->where('status', 'Active')->orderby('department_code', 'asc')->get();

                // $paboe = DB::table('annual_budget_other_emp')->where('status', 'Active')->get();

            } else {
                $instituteCodes = implode(',', array_map(function ($code) {
                    return "'" . addslashes($code) . "'";
                }, $get_emp_institute));

                $departmentCodes = implode(',', array_map('intval', $get_emp_department));

                $proposed_annual_budget_list = DB::select("
            SELECT 
                ac.company_name,
                ai.institute_name AS institute,
                ai.project_name AS project,
                ai.faculty_name AS faculty,
                ad.department_name AS department,
                abga.budget_group_acc,
                abt.budget_acc_type AS budget_type,
                a.company_code,
                a.total_amount,
                a.items,
                a.id,
                a.pab_no,
                a.budget_year,
                a.approval,
                a.project_code,
                a.faculty_code,
                a.department_code,
                a.institute_code,
                a.budget_type_code,
                a.edit_status,
                a.budget_group_acc_code
                FROM proposed_annual_budget a
                LEFT JOIN acc_companies ac ON ac.company_code = a.company_code
                LEFT JOIN acc_institute ai ON ai.institute_code = a.institute_code
                LEFT JOIN acc_department ad ON ad.department_code = a.department_code
                LEFT JOIN acc_budget_group_accounts abga ON abga.budget_group_acc_code = a.budget_group_acc_code
                LEFT JOIN acc_budget_account_type abt ON abt.budget_acc_type_code = a.budget_type_code
                WHERE (a.institute_code IN ($instituteCodes)
                    OR a.department_code IN ($departmentCodes))
                    AND a.edit_status = 'false'
                    AND a.saved_as = 'draft'
                ORDER BY a.id ASC
                ");
            }

            // dd($proposed_annual_budget_list);
            // $proposed_annual_budget_list = DB::table('proposed_annual_budget')->get();
            // $proposed_annual_budget_list = DB::select("SELECT
            // (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
            // (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
            // (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
            // (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
            // (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
            // (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
            // (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,
            // company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code
            // FROM proposed_annual_budget a
            // where a.institute_code=''
            // ORDER BY id asc");
            // dd($items);
            return view(
                'accounts.finance.annual_budget.proposed_annual_budget.draft_listing',
                compact(
                    'proposed_annual_budget_list',
                    'institutes',
                    'department',
                    'budget_group_accounts',
                    'budget_account_type',
                    'years',
                    'pab_salaries_listing',
                    'pab_other_emp_listing',
                    'pab_vacant_salaries_listing',
                    'pab_hostel_income_listing',
                    'pab_transport_income_listing',
                    'pab_other_fee_income_listing',
                    'pab_other_income_listing',
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }


    public function proposedAnnualBudgetDraftListingSearch(Request $request)
    {
        $query = DB::table('proposed_annual_budget as a')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'a.company_code')
            ->leftJoin('acc_institute as ai', 'ai.institute_code', '=', 'a.institute_code')
            ->leftJoin('acc_department as ad', 'ad.department_code', '=', 'a.department_code')
            ->leftJoin('acc_budget_group_accounts as abga', 'abga.budget_group_acc_code', '=', 'a.budget_group_acc_code')
            ->leftJoin('acc_budget_account_type as abt', 'abt.budget_acc_type_code', '=', 'a.budget_type_code')
            ->select(
                'ac.company_name',
                'ai.institute_name as institute',
                'ai.project_name as project',
                'ai.faculty_name as faculty',
                'ad.department_name as department',
                'abga.budget_group_acc',
                'abt.budget_acc_type as budget_type',
                'a.company_code',
                'a.total_amount',
                'a.items',
                'a.date',
                'a.id',
                'a.pab_no',
                'a.approval',
                'a.budget_year',
                'a.project_code',
                'a.faculty_code',
                'a.department_code',
                'a.institute_code',
                'a.budget_type_code',
                'a.edit_status',
                'a.budget_group_acc_code'
            );
        // ->where('a.edit_status', 'false')
        // ->where('a.saved_as', 'draft');

        // Ensure at least one filter is selected
        if (
            !$request->filled('institute_code') &&
            !$request->filled('department_code') &&
            !$request->filled('budget_type_code') &&
            !$request->filled('budget_group_acc_code')
        ) {
            return response()->json(['error' => 'Please Select At Least One Filter.'], 422);
        }

        // Dynamic filters
        if ($request->filled('institute_code')) {
            $query->whereIn('a.institute_code', (array) $request->institute_code);
        }

        if ($request->filled('department_code')) {
            $query->whereIn('a.department_code', (array) $request->department_code);
        }

        if ($request->filled('budget_type_code')) {
            $query->whereIn('a.budget_type_code', (array) $request->budget_type_code);
        }

        if ($request->filled('budget_group_acc_code')) {
            $query->whereIn('a.budget_group_acc_code', (array) $request->budget_group_acc_code);
        }

        $proposed_annual_budget_list = $query->where('budget_year', $request->year)->orderBy('a.id', 'asc')->get();
        // dd($proposed_annual_budget_list);
        $html = '';

        foreach ($proposed_annual_budget_list as $key => $item) {

            $budget_total_amount = DB::table('proposed_annual_budget_items')->where('pab_id', $item->id)->sum('total_budget_amount');
            // Re-fetching the full item (if needed, else just use $item->date) ->where('saved_as','draft')
            $formattedDate = date('d-F-Y', strtotime($item->date));

            $html .= '<tr>';

            $html .= '<td>' . ++$key . '</td>';
            $html .= '<td>' . $formattedDate . '</td>';
            $html .= '<td>' . $item->budget_year . '</td>';
            $html .= '<td>' . $item->institute . ' - ' . $item->institute_code . '</td>';
            $html .= '<td>' . $item->department . ' - ' . $item->department_code . '</td>';
            $html .= '<td>' . $item->budget_type . ' - ' . $item->budget_type_code . '</td>';
            $html .= '<td>' . $item->budget_group_acc . ' - ' . $item->budget_group_acc_code . '</td>';
            $html .= '<td>' . $budget_total_amount . '</td>';

            $html .= '<td>
                    <a href="' . route('proposedannualbudget-inner', ['id' => $item->id]) . '" class="btn btn-sm btn-cyan" target="_blank">
                        Detail
                    </a>
                  </td>';

            $html .= '<td>
                  <a href="' . url('/acc/proposedannualbudget/pdf/' . $item->id) . '" target="_blank">
                      <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                  </a>
                </td>';

            $html .= '<td>
                    <a href="' . route('proposedannualbudget-edit', ['id' => $item->id]) . '" class="btn btn-sm btn-success" target="_blank" style="font-size: 10px">
                        Edit
                    </a>
                  </td>';

            //   if (in_array(auth()->user()->emp_id, ['1002899', '1005359', '1006151', '1005713'])) {
            //     $checked = $item->approval ? 'checked' : '';
            //     $hiddenVal = $item->approval ? '1' : '0';
            //     $html .= '<td>
            //         <span style="display:none;">' . $hiddenVal . '</span>
            //         <input type="checkbox" ' . $checked . ' name="approval"
            //             class="approval-checkbox" data-approval-id="' . $item->id . '">
            //     </td>';
            // }

            $html .= '</tr>';
        }
        // dd($html);
        return response($html);
    }


    public function proposedAnnualBudgetEdit($id)
    {
        $department = DB::table('acc_department')->select('*')->get();
        $budget_group_account = DB::table('acc_budget_group_accounts')->select('*')->get();
        $items_codes = DB::table('acc_items')->select('*')->get();

        $desig = DB::table('designations_all')->get();

        $pab = DB::table('proposed_annual_budget')->where('id', $id)
            ->orderBy('department_code', 'asc')
            ->first();

        $pabi = DB::table('proposed_annual_budget_items')
            ->where('pab_id', $pab->id)
            ->orderby('id', 'asc')
            ->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget.edit',
            compact('department', 'budget_group_account', 'items_codes', 'desig', 'pab', 'pabi')
        );
    }

    public function proposedAnnualBudgetUpdate(Request $request, $pab_id)
    {
        // dd($request->all());
        $table_id = DB::table('proposed_annual_budget_items')->max('id');
        $new_id = $table_id + 1;

        if (isset($request->items) && is_array($request->items)) {
            foreach ($request->items as $index => $item) {
                if (isset($item['id'])) {
                    DB::table('proposed_annual_budget_items')
                        ->where('id', $item['id'])
                        ->where('pab_id', $request->parent_id)
                        ->update([
                            'department_code' => $item['department_code'],
                            'budget_group_acc_code' => $item['budget_group_acc_code'],
                            'item_code' => $item['item_code'],
                            'title_of_item' => $item['title_of_item'],
                            'measurement_of_unit' => $item['measurement_of_unit'],
                            'quantity' => $item['quantity'],
                            'per_qty_budget' => $item['per_qty_budget'],
                            'total_budget_amount' => $item['total_budget_amount'],
                            'item_requirement' => $item['item_requirement'],
                            'required_month' => date('Y-m', strtotime($item['required_month'])) . '-01',
                            'specification_of_item' => $item['specification_of_item'],
                            'updated_at' => now(),
                            'updated_by' => auth()->user()->emp_id,
                        ]);
                } else {
                    DB::table('proposed_annual_budget_items')->insert([
                        'id' => $new_id,
                        'pab_id' => $request->parent_id,
                        'department_code' => $item['department_code'],
                        'budget_group_acc_code' => $item['budget_group_acc_code'],
                        'item_code' => $item['item_code'],
                        'title_of_item' => $item['title_of_item'],
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['quantity'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'item_requirement' => $item['item_requirement'],
                        'required_month' => date('Y-m', strtotime($item['required_month'])) . '-01',
                        'specification_of_item' => $item['specification_of_item'],
                        'created_at' => date('Y-m-d'),
                        'created_by' => auth()->user()->emp_id,
                    ]);
                }
                $new_id++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Proposed Annual Budget Updated Successfully'
        ]);
    }

    public function proposedAnnualBudgetSubmit($id)
    {
        // Step 1: Fetch the existing records
        $pab = DB::table('proposed_annual_budget')->where('id', $id)->first();

        $pabi_items = DB::table('proposed_annual_budget_items')
            ->where('pab_id', $pab->id)
            ->orderBy('id', 'asc')
            ->get();

        // Step 2: Insert into proposed_annual_budget (as draft)
        $new_pab_id = DB::table('proposed_annual_budget')->insertGetId([
            'pab_no' => $pab->pab_no,
            'budget_year' => $pab->budget_year,
            'date' => $pab->date,
            'company_code' => $pab->company_code,
            'project_code' => $pab->project_code,
            'department_code' => $pab->department_code,
            'institute_code' => $pab->institute_code,
            'faculty_code' => $pab->faculty_code,
            'budget_type_code' => $pab->budget_type_code,
            'budget_group_acc_code' => $pab->budget_group_acc_code,
            'total_amount' => $pab->total_amount,
            'saved_as' => 'draft', // changed
            'edit_status' => 'false', // added
            'is_active' => $pab->is_active,
            'items' => $pab->items,
            'created_by' => auth()->user()->emp_id,
            'created_at' => now(),
        ]);

        $maxId = DB::table('proposed_annual_budget_items')->max('id');
        $nextId = $maxId + 1;

        foreach ($pabi_items as $item) {
            DB::table('proposed_annual_budget_items')->insert([
                'id' => $nextId++,
                'pab_id' => $new_pab_id,
                'department_code' => $item->department_code,
                'budget_group_acc_code' => $item->budget_group_acc_code,
                'item_code' => $item->item_code,
                'title_of_item' => $item->title_of_item,
                'measurement_of_unit' => $item->measurement_of_unit,
                'quantity' => $item->quantity,
                'per_qty_budget' => $item->per_qty_budget,
                'specification_of_item' => $item->specification_of_item,
                'total_budget_amount' => $item->total_budget_amount,
                'item_requirement' => $item->item_requirement,
                'required_month' => $item->required_month,
                'budget_year' => $item->budget_year,
                'sub_gl_acc_code' => $item->sub_gl_acc_code,
                'sub_gl_acc_title' => $item->sub_gl_acc_title,
                'institute_code' => $item->institute_code,
                'created_by' => auth()->user()->emp_id,
                'created_at' => now(),
            ]);
        }


        $pab = DB::table('proposed_annual_budget')->where('id', $id)->update(['edit_status' => 'false']);

        return redirect()->route('proposedannualbudget-listing')->with('message', 'Budget Submitted Successfully.');
    }


    public function proposedAnnualBudgetsalariesSubmit($id)
    {
        $pab = DB::table('proposed_annual_budget_salaries')->where('id', $id)->update(['edit_status' => 'false']);
        return back()->with('message', 'Salaries Budget Submitted Successfully.');
    }

    public function proposedAnnualBudgetvacantsalariesSubmit($id)
    {
        $pab = DB::table('proposed_annual_budget_vacant')->where('id', $id)->update(['edit_status' => 'false']);
        return back()->with('message', 'Vacant Budget Submitted Successfully.');
    }


    public function proposedAnnualBudgetotherempSubmit($id)
    {
        $pab = DB::table('annual_budget_other_emp')->where('id', $id)->update(['edit_status' => 'false']);
        return back()->with('message', 'Other Employee Budget Submitted Successfully.');
    }

    public function proposedAnnualBudgetInner(Request $request, $id)
    {
        $proposed_annual_budget_inner_listing = DB::select("SELECT
                 (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                 (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
                 item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
                 FROM proposed_annual_budget_items a
                 WHERE pab_id='" . $id . "'
                 ORDER BY id asc");

        // $wtr = DB::table('acc_withholding_tr_detail')->select('*')->where('acc_wtr_id', $id)->get();
        return view("accounts.finance.annual_budget.proposed_annual_budget.inner", compact('proposed_annual_budget_inner_listing'));
    }


    public function proposedAnnualBudgetPdf($id)
    {
        $proposed_annual_budget_list = DB::select("SELECT
            (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
            (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
            (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
            (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
            (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
            (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
            (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,
            company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code
            FROM proposed_annual_budget a
            WHERE id='" . $id . "'
            ORDER BY id asc");

        $proposed_annual_budget_inner_listing = DB::select("SELECT
                 (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
                 (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
                 item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
                 FROM proposed_annual_budget_items a
                 WHERE pab_id='" . $id . "'
                 ORDER BY id asc");

        $data = [
            'proposed_annual_budget_inner_listing' => $proposed_annual_budget_inner_listing,
            'proposed_annual_budget_list' => $proposed_annual_budget_list
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget.proposed_annual_budget_pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Capital & Other Expense.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget.proposed_annual_budget_pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('proposed_annual_budget.pdf');
    }

    function lastYearProposedAnnualBudget(Request $request)
    {
        $institute_code = $request->f_code;
        $budget_type = $request->b_type_code;
        $budget_year = $request->budget_year;
        $r_department_id = $request->r_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $institute_code)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $budget_year);
        // ->where('company_code', $request->input('company_code'));

        if (!empty($institute_code)) {
            $query->where('institute_code', $institute_code);
        }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $report = $query->first();

        if (!empty($report)) {
            $show_edit = true;
            $reportItems = DB::table('acc_collection_disbursements_report_items')
                ->where('pabr_id', $report->id)
                ->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
                ->get();
        } else {
            $show_edit = false;
            $reportItems = [];
        }

        // $data = DB::table('proposed_annual_budget_items as i')
        //     ->select('i.*', 'd.department_name as department', 'b.budget_group_acc as budget_group_acc')
        //     ->join('proposed_annual_budget as p', 'p.id', '=', 'i.pab_id')
        //     ->join('acc_department as d', 'd.department_code', '=', 'i.department_code')
        //     ->join('acc_budget_group_accounts as b', 'b.budget_group_acc_code', '=', 'i.budget_group_acc_code')
        //     ->where('p.institute_code', $faculty_code)
        //     ->where('p.budget_type_code', $budget_type)
        //     ->where('p.budget_year', $budget_year)
        //     ->get()->toArray();

        $html = '';
        $html .= '<tr><td style="text-align: left" colspan="9">(b) Other Expenses</td></tr>';
        $from_date = '2024-07-01';
        $to_date = '2025-06-30';
        foreach ($reportItems as $key => $item) {
            $key++;
            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_budget_group_acc(
                $item->other_expenses_detail_group_acc_code,
            );
            if (!empty($get_cms_old_ids)) {
                $cms_old_ids = implode(',', $get_cms_old_ids);
            } else {
                $cms_old_ids = '';
            }

            if ($cms_old_ids != '') {
                $total_show = DB::select(
                    "SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
FROM transactions_drcr_ums
WHERE detail_account_id IN ($cms_old_ids)
AND (project_id='" .
                        $projectOld .
                        "' or nvl('" .
                        $projectOld .
                        "',0)=0)
AND (faculty_id='" .
                        $facultyOld .
                        "' or nvl('" .
                        $facultyOld .
                        "',0)=0)
AND TRUNC(transaction_date) between '" .
                        $from_date .
                        "' and '" .
                        $to_date .
                        "'",
                );
                $total_amount = $total_show[0]->balance;
            } else {
                $total_amount = 0;
            }

            $get_budget_amount = $item->other_expenses_budget;
            // dd($cms_old_ids,$item->budget_group_acc_code,$budgetYear);
            $projected_a = $get_budget_amount - $total_amount;
            $actualpprojected_a = $total_amount + $projected_a;
            $surplus_a = $get_budget_amount - $actualpprojected_a;

            if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
            } else {
                $utilization_a = 0;
            }

            $get_budget_amount = DB::table('proposed_annual_budget_items')
                ->join('proposed_annual_budget', 'proposed_annual_budget_items.pab_id', '=', 'proposed_annual_budget.id')
                ->where('proposed_annual_budget.budget_year', '2024-25')
                ->where('proposed_annual_budget.budget_group_acc_code', $item->other_expenses_detail_group_acc_code)
                ->where('proposed_annual_budget.institute_code', $institute_code) // use correct var
                ->sum('proposed_annual_budget_items.total_budget_amount');

            $html .= '
            <tr>
                <td style="text-align: left">' . $key . '. ' . $item->other_expenses_detail_group_acc . '</td>
                <td>' . $item->other_expenses_budget . '</td>
                <td>' . $total_amount . '</td>
                <td>' . $projected_a . '</td>
                <td>' . $actualpprojected_a . '</td>
            </tr>';
        }

        return response()->json([
            'status' => true,
            'html' => $html
        ]);
    }

    public function proposedAnnualBudget_getbprojectitembybgroupacc(Request $request)
    {
        $input = $request->all();
        $company_code = $input['company_code'];
        $bgroup_code = $input['bgroup_code'];

        $projectbudgetitem_list = DB::table('acc_budget_item_forproject')->select('*')->where('assign_company', $company_code)->where('budget_group_code', $bgroup_code)->where('Status', 'Active')->get();

        $projectbudgetitem_dropdown = '';
        $projectbudgetitem_dropdown .= '<option value="">Select Budget Items</option>';
        foreach ($projectbudgetitem_list as $row) {
            $projectbudgetitem_dropdown .= '<option value="' . $row->bp_item_code . '">' . $row->bp_item . ' - (' . $row->bp_item_code . ')</option>';
        }

        $output = [
            'response' =>
            [
                'projectbudgetitem_dropdown' => $projectbudgetitem_dropdown
            ],
        ];
        return response()->json($output);
    }

    public function proposedAnnualBudget_getbprojectitemtitlebycode(Request $request)
    {
        $input = $request->all();
        $bpitem_code = $input['bpitem_code'];
        $get_projectbudgetitem_list = DB::table('acc_budget_item_forproject')->select('*')->where('bp_item_code', $bpitem_code)->where('Status', 'Active')->first();
        $projectbudgetitem_title = $get_projectbudgetitem_list->bp_item;

        $output = [
            'response' =>
            [
                'projectbudgetitem_title' => $projectbudgetitem_title
            ],
        ];

        return response()->json($output);
    }

    public function proposedAnnualBudgetStore(Request $request)
    {
        // dd($request->all());
        $pab_no = DB::table('proposed_annual_budget')->max('id');

        if ($pab_no == null) {
            $pab_no = 1;
        } else {
            $pab_no = $pab_no + 1;
        }

        $rules = [
            'budget_year' => 'required',
            'assign_company' => 'required',
            'assign_budget_type' => 'required',
        ];

        // $check_duplicate = DB::table('proposed_annual_budget')
        //     ->where('budget_year', $request->budget_year)
        //     ->where('company_code', $request->assign_company)
        //     ->where(function ($query) use ($request) {
        //         $query->where('department_code', $request->assign_department)
        //             ->orWhere('institute_code', $request->assign_institute);
        //     })
        //     ->where('budget_type_code', $request->assign_budget_type)
        //     ->where('budget_group_acc_code', $request->assign_budget_group_acc)
        //     ->count() > 0;

        $check_duplicate = DB::table('proposed_annual_budget')
            ->where('budget_year', $request->budget_year)
            ->where('company_code', $request->assign_company)
            ->where(function ($query) use ($request) {
                if (isset($request->assign_department)) {
                    $query->where('department_code', $request->assign_department);
                } else {
                    $query->where('institute_code', $request->assign_institute);
                }
            })
            ->where('budget_type_code', $request->assign_budget_type)
            ->where('budget_group_acc_code', $request->assign_budget_group_acc)
            ->count() > 0;
        if ($check_duplicate == true) {
            return back()->with('error', "Proposed Annual Budget Already Exists Of This Year {$request->budget_year}");
        } else {

            // $savedAsStatuses = ['proposed', 'draft'];

            // foreach ($savedAsStatuses as $saved_as) {

            $pab_id = DB::table('proposed_annual_budget')->insertGetId([
                'pab_no' => $pab_no,
                'budget_year' => $request->budget_year,
                'date' => \Carbon\Carbon::parse($request->date)->format('Y-m-d'),
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'department_code' => $request->assign_department,
                'institute_code' => $request->assign_institute,
                'faculty_code' => $request->assign_faculty,
                'budget_type_code' => $request->assign_budget_type,
                'budget_group_acc_code' => $request->assign_budget_group_acc,
                'total_amount' => $request->total_amount,
                'saved_as' => 'proposed',
                'is_active' => 1,
                'items' => count($request->items),
                'created_by' => auth()->user()->emp_id,
                'created_at' => date('Y-m-d'),
            ]);

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';
                if (isset($request->assign_department)) {
                    $depart = $request->assign_department;
                } else {
                    $depart = isset($item['department_id']) ? $item['department_id'] : '';
                }
                if (isset($request->assign_budget_group_acc)) {
                    $budget_group_acc = $request->assign_budget_group_acc;
                } else {
                    $budget_group_acc = $item['group_of_acc'];
                }

                if (isset($item['items_code'])) {
                    $get_sub_gl = DB::table('acc_items')->where('item_code', $item['items_code'])->first();
                    $get_sub_gl_title = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $get_sub_gl->sub_gl_acc_code)->first();
                    $pabitem_id = DB::table('proposed_annual_budget_items')->max('id');
                    $pabitem_no = $pabitem_id + 1;
                    DB::table('proposed_annual_budget_items')->insert([
                        'id' => $pabitem_no,
                        'pab_id' => $pab_id,
                        'department_code' => $depart,
                        'budget_group_acc_code' => $budget_group_acc,
                        'item_code' => $item['items_code'],
                        'title_of_item' => $item['title_of_item'],
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'specification_of_item' => $item['item_specification'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'item_requirement' => $item['item_requirement'],
                        'required_month' => date('Y-m', strtotime($item['required_month'])) . '-01',
                        'budget_year' => $request->budget_year,
                        'sub_gl_acc_code' => $get_sub_gl->sub_gl_acc_code,
                        'sub_gl_acc_title' => $get_sub_gl_title->sub_gl_acc,
                        'institute_code' => $request->assign_institute,
                        'created_by' => auth()->user()->emp_id,
                        'created_at' => date('Y-m-d'),
                    ]);
                }
            }
            // }
        }

        return redirect()->route('proposedannualbudget-create')->with(
            'status',
            'Successfully Saved As ' . $request->saved_as . ' Proposed Annual Budget Of This Year ' . $request->budget_year
        );
    }






    //Proposed Annual Budget
    // public function proposedAnnualBudgetCreate(Request $request)
    // {
    //     try {

    //         $companies = DB::table('acc_companies')->select('*')->get();
    //         $projects = DB::table('acc_institute')->select('*')->get();
    //         $institutes = DB::table('acc_institute')->select('*')->get();
    //         $faculties = DB::table('acc_faculties')->select('*')->get();
    //         $department = DB::table('acc_department')->select('*')->get();
    //         $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
    //         $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();
    //         $years = DB::table('acc_financial_year')->where('status', 'Active')->get();


    //         $items = DB::table('acc_items')
    //             ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //             ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
    //             ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
    //             // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
    //             ->get();

    //         return view(
    //             'accounts.finance.annual_budget.proposed_annual_budget.create',
    //             compact(
    //                 'companies',
    //                 'projects',
    //                 'institutes',
    //                 'faculties',
    //                 'department',
    //                 'budget_account_type',
    //                 'budget_group_accounts',
    //                 'items',
    //                 'years'
    //             )
    //         );
    //     } catch (Exception $e) {
    //         return response()->json('exception/error');
    //     }
    // }

    // public function proposedAnnualBudgetlisting(Request $request)
    // {
    //     try {
    //         // $proposed_annual_budget_list = DB::table('proposed_annual_budget')->get();
    //         $proposed_annual_budget_list = DB::select("SELECT
    //         (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
    //         (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
    //         (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
    //         (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
    //         (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
    //         (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
    //         (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,
    //         company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code
    //         FROM proposed_annual_budget a
    //         ORDER BY id asc");
    //         // dd($items);
    //         return view(
    //             'accounts.finance.annual_budget.proposed_annual_budget.listing',
    //             compact('proposed_annual_budget_list')
    //         );
    //     } catch (Exception $e) {
    //         return response()->json('exception/error');
    //     }
    // }

    // public function proposedAnnualBudgetInner(Request $request, $id)
    // {
    //     $proposed_annual_budget_inner_listing = DB::select("SELECT
    //              (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
    //              (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
    //              item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
    //              FROM proposed_annual_budget_items a
    //              WHERE pab_id='" . $id . "'
    //              ORDER BY id asc");
    //     //  dd($id,$proposed_annual_budget_inner_listing);
    //     // $wtr = DB::table('acc_withholding_tr_detail')->select('*')->where('acc_wtr_id', $id)->get();
    //     return view("accounts.finance.annual_budget.proposed_annual_budget.inner", compact('proposed_annual_budget_inner_listing'));
    // }

    // public function proposedAnnualBudgetPdf($id)
    // {
    //     // $split = explode("'",$id )
    //     // $wtr = DB::table('acc_withholding_tax_rate as wtr')
    //     //     ->join('acc_budget_group_accounts as p', 'p.budget_group_acc_code', '=', 'wtr.group_acc_id')
    //     //     ->join('acc_vendor_profile as avp', 'avp.id', '=', 'wtr.vendor_id')
    //     //     ->join('acc_type_of_inventory as toi', 'toi.type_code', '=', 'wtr.inventory_type_code')
    //     //     ->join('acc_companies as ac', 'ac.company_code', '=', 'wtr.company_code')
    //     //     ->select('wtr.*', 'p.budget_group_acc', 'avp.owner_name', 'toi.type_name', 'ac.company_name')->where('wtr.id', $id)->get();

    //     // $proposed_annual_budget_list = DB::table('proposed_annual_budget')->where('id',$id)->first();
    //     $proposed_annual_budget_list = DB::select("SELECT
    //         (SELECT company_name FROM acc_companies WHERE company_code=a.company_code) AS company_name,
    //         (SELECT institute_name FROM acc_institute WHERE institute_code=a.institute_code) AS institute,
    //         (SELECT project_name FROM acc_institute WHERE institute_code=a.institute_code) AS project,
    //         (SELECT faculty_name FROM acc_institute WHERE institute_code=a.institute_code) AS faculty,
    //         (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
    //         (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
    //         (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code=a.budget_type_code) AS budget_type,
    //         company_code,total_amount,items,id,pab_no,budget_year,project_code,faculty_code,department_code,institute_code,budget_type_code,budget_group_acc_code
    //         FROM proposed_annual_budget a
    //     WHERE id='" . $id . "'
    //         ORDER BY id asc");
    //     // dd('aa');
    //     // foreach ($proposed_annual_budget_list as $key => $item) {
    //     $proposed_annual_budget_inner_listing = DB::select("SELECT
    //              (SELECT department_name FROM acc_department WHERE department_code=a.department_code) AS department,
    //              (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code=a.budget_group_acc_code) AS budget_group_acc,
    //              item_code,title_of_item,measurement_of_unit,quantity,per_qty_budget,total_budget_amount,specification_of_item,required_month,item_requirement
    //              FROM proposed_annual_budget_items a
    //              WHERE pab_id='" . $id . "'
    //              ORDER BY id asc");

    //     // Convert the $items collection to an array and assign it to a new property
    //     // $wtr[0]->items = collect($proposed_annual_budget_inner_listing)->toArray();
    //     // }

    //     $data = [
    //         'proposed_annual_budget_inner_listing' => $proposed_annual_budget_inner_listing,
    //         'proposed_annual_budget_list' => $proposed_annual_budget_list
    //     ];

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.proposed_annual_budget.proposed_annual_budget_pdf', $data)->setPaper('a4', 'landscape');

    //     return $pdf->stream('proposed_annual_budget.pdf');
    // }

    // function lastYearProposedAnnualBudget(Request $request)
    // {
    //     $faculty_code = $request->f_code;
    //     $budget_type = $request->b_type_code;
    //     $budget_year = $request->budget_year;

    //     $data = DB::table('proposed_annual_budget_items as i')
    //         ->select('i.*', 'd.department_name as department', 'b.budget_group_acc as budget_group_acc')
    //         ->join('proposed_annual_budget as p', 'p.id', '=', 'i.pab_id')
    //         ->join('acc_department as d', 'd.department_code', '=', 'i.department_code')
    //         ->join('acc_budget_group_accounts as b', 'b.budget_group_acc_code', '=', 'i.budget_group_acc_code')
    //         ->where('p.faculty_code', $faculty_code)
    //         ->where('p.budget_type_code', $budget_type)
    //         ->where('p.budget_year', $budget_year)
    //         ->get()->toArray();

    //     if (count($data) > 0) {
    //         return response()->json(['status' => true, 'data' => $data]);
    //     } else {
    //         return response()->json(['status' => false]);
    //     }
    // }

    // public function proposedAnnualBudget_getbprojectitembybgroupacc(Request $request)
    // {
    //     $input = $request->all();
    //     $company_code = $input['company_code'];
    //     $bgroup_code = $input['bgroup_code'];

    //     $projectbudgetitem_list = DB::table('acc_budget_item_forproject')->select('*')->where('assign_company', $company_code)->where('budget_group_code', $bgroup_code)->where('Status', 'Active')->get();

    //     $projectbudgetitem_dropdown = '';
    //     $projectbudgetitem_dropdown .= '<option value="">Select Budget items</option>';
    //     foreach ($projectbudgetitem_list as $row) {
    //         $projectbudgetitem_dropdown .= '<option value="' . $row->bp_item_code . '">' . $row->bp_item . ' - (' . $row->bp_item_code . ')</option>';
    //     }

    //     $output = [
    //         'response' =>
    //         [
    //             'projectbudgetitem_dropdown' => $projectbudgetitem_dropdown
    //         ],
    //     ];
    //     return response()->json($output);
    // }

    // public function proposedAnnualBudget_getbprojectitemtitlebycode(Request $request)
    // {
    //     $input = $request->all();
    //     $bpitem_code = $input['bpitem_code'];
    //     $get_projectbudgetitem_list = DB::table('acc_budget_item_forproject')->select('*')->where('bp_item_code', $bpitem_code)->where('Status', 'Active')->first();
    //     $projectbudgetitem_title = $get_projectbudgetitem_list->bp_item;

    //     $output = [
    //         'response' =>
    //         [
    //             'projectbudgetitem_title' => $projectbudgetitem_title
    //         ],
    //     ];
    //     return response()->json($output);
    // }

    // public function proposedAnnualBudgetStore(Request $request)
    // {
    //     $pab_no = DB::table('proposed_annual_budget')->max('pab_no');

    //     if ($pab_no == null) {
    //         $pab_no = 1;
    //     } else {
    //         $pab_no = $pab_no + 1;
    //     }
    //     $rules = [
    //         // 'Pab_no' => 'required',
    //         'budget_year' => 'required',
    //         "date" => 'required',
    //         'assign_company' => 'required',
    //         'assign_project' => 'required',
    //         "assign_faculty" => 'required',
    //         'items' => 'required',
    //         'assign_budget_type' => 'required',
    //     ];

    //     $messages = [
    //         // 'Pab_no.required' => 'The Pab_no field is not generated.',
    //         'budget_year.required' => 'The budget year field is required.',
    //         'date.required' => 'The date field is required.',
    //         'assign_company.required' => 'The company field is required.',
    //         'assign_project.required' => 'The project field is required.',
    //         'assign_faculty.required' => 'The faculty field is required.',
    //         'items.required' => 'The items field is required.',
    //         'assign_budget_type.required' => 'The assign budget type field is required.',
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);

    //     if ($validator->fails()) {

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->withErrors($validator);
    //     }

    //     $check_duplicate = DB::table('proposed_annual_budget')
    //         ->where('budget_year', $request->budget_year)
    //         ->where('date', \Carbon\Carbon::parse($request->date)->format('Y-m-d'))
    //         ->where('company_code', $request->assign_company)
    //         ->where('project_code', $request->assign_project)
    //         ->where('institute_code', $request->assign_institute)
    //         ->where('faculty_code', $request->assign_faculty)
    //         ->where('budget_type_code', $request->assign_budget_type)
    //         ->where('budget_group_acc_code', $request->assign_budget_group_acc)
    //         ->where('department_code', $request->assign_department)
    //         ->count() > 0;
    //     // dd($check_duplicate,$request->assign_budget_type,$request->assign_budget_group_acc,$request->assign_faculty
    //     // ,$request->assign_institute,$request->assign_project,$request->assign_company,$request->budget_year);
    //     if ($check_duplicate == true) {

    //         return redirect()->route('proposedannualbudget-create')->with('error', 'PAB Already exists');
    //         // return redirect()
    //         //     ->back()
    //         //     ->withInput()
    //         //     ->withErrors($error);
    //     } else {

    //         try {
    //             DB::beginTransaction();

    //             $pab_id = DB::table('proposed_annual_budget')->insertGetId([
    //                 'Pab_no' => $pab_no,
    //                 'budget_year' => $request->budget_year,
    //                 'date' => \Carbon\Carbon::parse($request->date)->format('Y-m-d'),
    //                 'company_code' => $request->assign_company,
    //                 'project_code' => $request->assign_project,
    //                 'department_code' => $request->assign_department,
    //                 'institute_code' => $request->assign_institute,
    //                 'faculty_code' => $request->assign_faculty,
    //                 'budget_type_code' => $request->assign_budget_type,
    //                 'budget_group_acc_code' => $request->assign_budget_group_acc,
    //                 'total_amount' => $request->total_amount,
    //                 'saved_as' => $request->saved_as,
    //                 'is_active' => 1,
    //                 'items' => count($request->items)
    //             ]);

    //             foreach ($request->items as $index => $item) {
    //                 $depart = '';
    //                 $budget_group_acc = '';
    //                 if (isset($request->assign_department)) {
    //                     $depart = $request->assign_department;
    //                 } else {
    //                     $depart = $item['department_id'];
    //                 }
    //                 if (isset($request->assign_budget_group_acc)) {
    //                     $budget_group_acc = $request->assign_budget_group_acc;
    //                 } else {
    //                     $budget_group_acc = $item['group_of_acc'];
    //                 }
    //                 if (isset($item['items_code'])) {
    //                     DB::table('proposed_annual_budget_items')->insert([
    //                         'Pab_id' => $pab_id,
    //                         'department_code' => $depart,
    //                         'budget_group_acc_code' => $budget_group_acc,
    //                         'item_code' => $item['items_code'],
    //                         'title_of_item' => $item['title_of_item'],
    //                         'measurement_of_unit' => $item['measurement_of_unit'],
    //                         'quantity' => $item['total_qty'],
    //                         'per_qty_budget' => $item['per_qty_budget'],
    //                         'specification_of_item' => $item['item_specification'],
    //                         'total_budget_amount' => $item['total_budget_amount'],
    //                         'item_requirement' => $item['item_requirement'],
    //                         'required_month' => date('Y-m-d', strtotime($item['required_month']))
    //                     ]);
    //                 }
    //             }

    //             DB::commit();
    //             return redirect()->route('proposedannualbudget-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' PAB');
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             // Handle the exception (e.g., log it)
    //             $error = [
    //                 'message' => 'unexpected Exception'
    //             ];

    //             return redirect()
    //                 ->back()
    //                 ->withInput()
    //                 ->withErrors($error);
    //         }
    //     }
    // }





    //Draft Annual Budget

    public function draftAnnualBudgetCreate()
    {
        $currentYear = date("Y");
        $previousYear = $currentYear - 1;
        $secpreviousYear = $currentYear - 2;

        $year = $previousYear . '-' . substr($currentYear, -2);
        $last_year = $secpreviousYear . '-' . substr($previousYear, -2);

        $data = DB::table('proposed_annual_budget')->select('pab_no', 'id')->where('budget_year', $year)->where('is_active', 1)->get();

        return view('accounts.finance.annual_budget.draft_annual_budget.create', compact('data'));
    }

    public function draftAnnualBudgetGetData(Request $request)
    {
        $id = $request->id;

        $currentYear = date("Y");
        $previousYear = $currentYear - 1;
        $secpreviousYear = $currentYear - 2;

        $year = $previousYear . '-' . substr($currentYear, -2);
        $last_year = $secpreviousYear . '-' . substr($previousYear, -2);

        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_institute')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $faculties = DB::table('acc_faculties')->select('*')->get();
        $department = DB::table('acc_department')->select('*')->get();
        $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
        $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();

        $all_items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        $proposed_annual_budget = DB::table('proposed_annual_budget as p')
            ->select('p.*', 'c.company_name as company', 'i.institute_name as institute', 'i.project_name as project', 'f.faculty_name as faculty', 'abat.budget_acc_type as budget_type', 'abgc.budget_group_acc as budget_group_acc', 'd.department_name as department')
            ->where('p.id', $id)
            ->join('acc_companies as c', 'c.company_code', '=', 'p.company_code')
            ->join('acc_institute as i', 'i.institute_code', '=', 'p.institute_code')
            ->join('acc_faculties as f', 'f.faculty_code', '=', 'p.faculty_code')
            ->leftJoin('acc_department as d', 'd.department_code', '=', 'p.department_code') // Use leftJoin to handle null department
            ->join('acc_budget_account_type as abat', 'abat.budget_acc_type_code', '=', 'p.budget_type_code')
            ->join('acc_budget_group_accounts as abgc', 'abgc.budget_group_acc_code', '=', 'p.budget_group_acc_code')
            ->first();

        $items = DB::table('proposed_annual_budget_items as pi')
            ->select('pi.*')
            ->join('proposed_annual_budget as p', 'p.id', '=', 'pi.pab_id')
            ->where('pi.pab_id', $id)->where('p.budget_year', $year)
            ->get();

        foreach ($items as $index => $item) {
            $items_last = DB::table('proposed_annual_budget_items as pi')
                ->join('proposed_annual_budget as p', 'p.id', '=', 'pi.pab_id')
                ->where('p.budget_year', $last_year)
                ->where('pi.item_code', $item->item_code)
                ->where('pi.department_code', $item->department_code)
                ->first();

            if (isset($items_last)) {
                $items[$index]->last_year_per_qty_budget = $items_last->per_qty_budget;
                $items[$index]->last_year_quantity = $items_last->quantity;
                $items[$index]->last_year_total_budget_amount = $items_last->total_budget_amount;
            } else {
                $items[$index]->last_year_per_qty_budget = 0;
                $items[$index]->last_year_quantity = 0;
                $items[$index]->last_year_total_budget_amount = 0;
            }
        }

        $proposed_annual_budget->items = $items;

        return response()->json([
            'status' => true,
            'data' => $proposed_annual_budget,
            'companies' => $companies,
            'projects' => $projects,
            'institutes' => $institutes,
            'faculties' => $faculties,
            'department' => $department,
            'budget_account_type' => $budget_account_type,
            'budget_group_accounts' => $budget_group_accounts,
            'all_items' => $all_items
        ]);
    }

    public function draftAnnualBudgetStore(Request $request)
    {
        $dab_no = DB::table('draft_annual_budget')->max('dab_no');

        if ($dab_no == null) {
            $dab_no = 1;
        } else {
            $dab_no = $dab_no + 1;
        }
        $rules = [
            // 'Pab_no' => 'required',
            'budget_year' => 'required',
            "date" => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            "assign_faculty" => 'required',
            'items' => 'required',
        ];

        $messages = [
            'Pab_no.required' => 'The Pab_no field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The items field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        try {
            DB::beginTransaction();

            $dab_id = DB::table('draft_annual_budget')->insertGetId([
                'dab_no' => $dab_no,
                'pab_no' => $request->pab_no,
                'budget_year' => $request->budget_year,
                'date' => \Carbon\Carbon::parse($request->date)->format('Y-m-d'),
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'department_code' => $request->assign_department,
                'institute_code' => $request->assign_institute,
                'faculty_code' => $request->assign_faculty,
                'total_amount' => $request->total_amount,
                'saved_as' => $request->saved_as,
                'is_active' => 1,
                'items' => count($request->items),
                'created_by' => auth()->id()
            ]);

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';
                if (isset($request->assign_department)) {
                    $depart = $request->assign_department;
                } else {
                    $depart = $item['department_id'];
                }
                if (isset($request->assign_budget_group_acc)) {
                    $budget_group_acc = $request->assign_budget_group_acc;
                } else {
                    $budget_group_acc = $item['group_of_acc'];
                }
                if (isset($item['items_code'])) {
                    DB::table('draft_annual_budget_items')->insert([
                        'dab_id' => $dab_id,
                        'department_code' => $depart,
                        'budget_type_code' => $item['budget_type'],
                        'budget_group_acc_code' => $budget_group_acc,
                        'item_code' => $item['items_code'],
                        'title_of_item' => $item['title_of_item'],
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'specification_of_item' => $item['item_specification'],
                        'last_quantity' => $item['last_total_qty'],
                        'last_per_qty_budget' => $item['last_per_qty_budget'],
                        'last_total_budget_amount' => $item['last_total_budget_amount'],
                    ]);
                }
            }

            DB::table('proposed_annual_budget')->where('pab_no', $request->pab_no)->update(['is_active' => 0]);
            DB::commit();

            return redirect()->route('draftannualbudget-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' DAB');
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception (e.g., log it)
            $error = [
                'message' => $e
            ];

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($e);
        }
    }

    //Proposed Annual Budget

    public function ApprovedAnnualBudgetCreate(Request $request)
    {
        try {
            $currentYear = date("Y");
            $previousYear = $currentYear - 1;
            $secpreviousYear = $currentYear - 2;

            $year = $previousYear . '-' . substr($currentYear, -2);
            $last_year = $secpreviousYear . '-' . substr($previousYear, -2);

            $data = DB::table('draft_annual_budget')->select('dab_no', 'id')->where('budget_year', $year)->where('is_active', 1)->get();

            return view('accounts.finance.annual_budget.approved_annual_budget.create', compact('data'));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function ApprovedAnnualBudgetGetData(Request $request)
    {
        $id = $request->id;

        $currentYear = date("Y");
        $previousYear = $currentYear - 1;
        $secpreviousYear = $currentYear - 2;

        $year = $previousYear . '-' . substr($currentYear, -2);
        $last_year = $secpreviousYear . '-' . substr($previousYear, -2);

        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_institute')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $faculties = DB::table('acc_faculties')->select('*')->get();
        $department = DB::table('acc_department')->select('*')->get();
        $budget_account_type = DB::table('acc_budget_account_type')->select('*')->get();
        $budget_group_accounts = DB::table('acc_budget_group_accounts')->select('*')->get();

        $all_items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        $draft_annual_budget = DB::table('draft_annual_budget as p')
            ->select('p.*', 'c.company_name as company', 'i.institute_name as institute', 'i.project_name as project', 'f.faculty_name as faculty', 'd.department_name as department')
            ->where('p.id', $id)
            ->join('acc_companies as c', 'c.company_code', '=', 'p.company_code')
            ->join('acc_institute as i', 'i.institute_code', '=', 'p.institute_code')
            ->join('acc_faculties as f', 'f.faculty_code', '=', 'p.faculty_code')
            ->leftJoin('acc_department as d', 'd.department_code', '=', 'p.department_code') // Use leftJoin to handle null department
            // ->join('acc_budget_account_type as abat', 'abat.budget_acc_type_code', '=', 'p.budget_type_code')
            // ->join('acc_budget_group_accounts as abgc', 'abgc.budget_group_acc_code', '=', 'p.budget_group_acc_code')
            ->first();

        $items = DB::table('draft_annual_budget_items as pi')
            ->select('pi.*')
            ->join('draft_annual_budget as p', 'p.id', '=', 'pi.dab_id')
            ->where('pi.dab_id', $id)->where('p.budget_year', $year)
            ->get();

        $draft_annual_budget->items = $items;

        return response()->json([
            'status' => true,
            'data' => $draft_annual_budget,
            'companies' => $companies,
            'projects' => $projects,
            'institutes' => $institutes,
            'faculties' => $faculties,
            'department' => $department,
            'budget_account_type' => $budget_account_type,
            'budget_group_accounts' => $budget_group_accounts,
            'all_items' => $all_items
        ]);
    }

    public function ApprovedAnnualBudgetStore(Request $request)
    {
        $aab_no = DB::table('approved_annual_budget')->max('aab_no');

        if ($aab_no == null) {
            $aab_no = 1;
        } else {
            $aab_no = $aab_no + 1;
        }
        $rules = [
            // 'Pab_no' => 'required',
            'budget_year' => 'required',
            "date" => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            "assign_faculty" => 'required',
            'items' => 'required',
        ];

        $messages = [
            'Pab_no.required' => 'The Pab_no field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The items field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        try {
            DB::beginTransaction();

            $aab_id = DB::table('approved_annual_budget')->insertGetId([
                'aab_no' => $aab_no,
                'dab_no' => $request->dab_no,
                'budget_year' => $request->budget_year,
                'date' => \Carbon\Carbon::parse($request->date)->format('Y-m-d'),
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'department_code' => $request->assign_department,
                'institute_code' => $request->assign_institute,
                'faculty_code' => $request->assign_faculty,
                'total_amount' => $request->total_amount,
                'saved_as' => $request->saved_as,
                'is_active' => 1,
                'items' => count($request->items),
                'created_by' => auth()->id()
            ]);

            foreach ($request->items as $index => $item) {
                $depart = '';
                $budget_group_acc = '';
                if (isset($request->assign_department)) {
                    $depart = $request->assign_department;
                } else {
                    $depart = $item['department_id'];
                }
                if (isset($request->assign_budget_group_acc)) {
                    $budget_group_acc = $request->assign_budget_group_acc;
                } else {
                    $budget_group_acc = $item['group_of_acc'];
                }
                if (isset($item['items_code'])) {
                    DB::table('approved_annual_budget_items')->insert([
                        'aab_id' => $aab_id,
                        'project_code' => $item['faculty'],
                        'institute_code' => $item['institute'],
                        'faculty_code' => $item['faculty'],
                        'department_code' => $depart,
                        'budget_type_code' => $item['budget_type'],
                        'budget_group_acc_code' => $budget_group_acc,
                        'item_code' => $item['items_code'],
                        'title_of_item' => $item['title_of_item'],
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'specification_of_item' => $item['item_specification'],
                        'last_quantity' => $item['last_total_qty'],
                        'last_per_qty_budget' => $item['last_per_qty_budget'],
                        'last_total_budget_amount' => $item['last_total_budget_amount'],
                    ]);
                }
            }

            DB::table('draft_annual_budget')->where('dab_no', $request->dab_no)->update(['is_active' => 0]);
            DB::commit();

            return redirect()->route('Approvedannualbudget-create')->with('status', 'Successfully saved as ' . $request->saved_as . ' Aprroved Annual Budget');
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception (e.g., log it)
            $error = [
                'message' => $e
            ];

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($e);
        }
    }

    // Collection & Disbursements

    public function collectiondisbursements_report(Request $request)
    {
        $report = [];
        $report2 = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $query = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report = $query->first();

            $get_current_year = DB::table('acc_financial_year')
                ->where('financial_year', $budget_year)
                ->first();

            $previous_code = $get_current_year->financial_year_code - 1;
            $get_current_year_1 = DB::table('acc_financial_year')
                ->where('financial_year_code', $previous_code)
                ->first();
            $query2 = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $get_current_year_1->financial_year)
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query2->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query2->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report2 = $query2->first();

            if (!empty($report)) {
                $show_edit = true;
                $reportItems = DB::table('acc_collection_disbursements_report_items')
                    ->where('pabr_id', $report->id)
                    ->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
                    ->get();
            } else {
                $show_edit = false;
            }

            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();
        }

        return view(
            'accounts.finance.annual_budget.budget_reports.collectiondisbursements_report',
            compact(
                'report',
                'report2',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_department_id',
                'show_edit',
                'facultyOld',
                'projectOld',
                'from_date',
                'to_date',
                'budget_year'
            )
        );
    }

    public function collectiondisbursements_report_editheadwise(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;
        $r_institute_id1 = null;

        if (isset($request->submitbtn)) {

            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_institute_id1 = $request->institute_code1;
            $r_department_id = $request->department_code;
            // $from_date = '2024-07-01';
            // $to_date = '2024-12-31';
            $from_date = $request->input('from_date');
            $to_date = $request->input('to_date');

            // Convert to desired format (if needed)
            $from_date = date('Y-m-d', strtotime($from_date));
            $to_date = date('Y-m-d', strtotime($to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id1)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;
            $query = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $budget_year)
                ->where('institute_code', $r_institute_id1)
                ->where('company_code', $r_comp_code);
            $report = $query->first();
            $show_edit = true;

            $reportItems = DB::table('acc_collection_disbursements_report_items');
            if (isset($r_institute_id)) {
                $reportItems->where('other_expenses_detail_group_acc_code', $r_institute_id);
            }
            if (isset($r_institute_id1)) {
                $reportItems->where('institute_code', $r_institute_id1);
            }
            $reportItems->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
                ->get();

            $reportItems = DB::table('acc_collection_disbursements_report_items')
                ->join('acc_collection_disbursements_report', 'acc_collection_disbursements_report.id', '=', 'acc_collection_disbursements_report_items.pabr_id');
            if (isset($r_institute_id)) {
                $reportItems->where('acc_collection_disbursements_report_items.other_expenses_detail_group_acc_code', $r_institute_id);
            }
            if (isset($r_institute_id1)) {
                $reportItems->where('acc_collection_disbursements_report_items.institute_code', $r_institute_id1);
            }
            $reportItems = $reportItems->where('acc_collection_disbursements_report.budget_year', $budget_year)
                ->select('acc_collection_disbursements_report_items.*', 'acc_collection_disbursements_report_items.id as child_id')
                ->orderBy('acc_collection_disbursements_report_items.OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
                ->get();

            // $reportItems->get();
            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();
        }

        return view(
            'accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_editheadwise',
            compact(
                'report',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_institute_id1',
                'r_department_id',
                'show_edit',
                'facultyOld',
                'projectOld',
                'from_date',
                'to_date',
                'budget_year',
                'to_date'
            )
        );
    }

    public function salaries_report(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $facultyOld = null;
        $projectOld = null;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $query = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report = $query->first();

            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();

        }
        return view(
            'accounts.finance.annual_budget.salaries_report.salaries_report',
            compact(
                'report',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_department_id',
                'facultyOld',
                'projectOld',
                'budget_year'
            )
        );
    }

    public function salaries_report_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $data = [
            'r_institute_id' => $r_institute_id,
            'institute_name' => $institute->institute_name,
            'budget_year' => $budget_year,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.salaries_report.salaries_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Salaries Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.salaries_report.salaries_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('salaries_report.pdf');
    }

    public function proposedAnnualBudgetSalariesTopReportPdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $institute = DB::table('acc_institute as ai')->select('*')->whereNotIn('institute_code', ['HIMSCC', 'HIETNC', 'HIETBC', 'HIETCC', 'DPTMC', 'DPTIC', 'FEMIC', 'FSSHCC', 'FMSKDA'])->get();
        $bud = DB::table('acc_financial_year')->where('financial_year_code', $budget_year)->first();
        // dd($bud);
        $pabs = DB::table('proposed_annual_budget_salaries as pabs')
            //->join('acc_companies as ac', 'ac.company_code', '=', 'pabs.company_code')
            //->join('acc_institute as ai', 'ai.institute_code', '=', 'pabs.institute_code')
            //->select('pabs.*', 'pabs.id as id', 'ac.company_name', 'ai.institute_name')
            //->where('pabs.id', $id)
            ->get();

        $pabs = DB::select(
            "SELECT
                    (SELECT company_name FROM acc_companies WHERE company_code = a.company_code) AS company_name,
                    (SELECT institute_name FROM acc_institute WHERE institute_code = a.institute_code) AS institute,
                    (SELECT project_name FROM acc_institute WHERE institute_code = a.institute_code) AS project,
                    (SELECT faculty_name FROM acc_institute WHERE institute_code = a.institute_code) AS faculty,
                    (SELECT department_name FROM acc_department WHERE department_code = a.department_code) AS department,
                    (SELECT budget_group_acc FROM acc_budget_group_accounts WHERE budget_group_acc_code = a.budget_group_acc) AS budget_group_acc,
                    (SELECT budget_acc_type FROM acc_budget_account_type WHERE budget_acc_type_code = a.budget_type) AS budget_type,
                    company_code, pabs_no, budget_year, department_code, institute_code, 
                    budget_type AS budget_type_code, 
                    budget_group_acc AS budget_group_acc_code, 
                    budget_item, id
                FROM proposed_annual_budget_salaries a 
                WHERE budget_year = ?
                ORDER BY id ASC",
            [$bud->financial_year]
        );


        $data = [
            'pabs' => $pabs,
            'institute' => $institute,
            'budget_year' => $budget_year
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.salaries_report.toppdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Top Salaries.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.salaries_report.toppdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->Stream('proposed_annual_budget_top_salaries.pdf');
    }

    public function collectiondisbursementsreport_store(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        // Check if the record already exists
        // $existingRecord = DB::table('acc_collection_disbursements_report')
        //     ->where('budget_year', $request->input('budget_year'))
        //     ->where('company_code', $request->input('company_code'))
        //     ->where('institute_code', $request->input('institute_code'))
        //     ->where('department_code', $request->input('department_code'))
        //     ->first();

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $request->input('budget_year'))
            ->where('company_code', $request->input('company_code'));

        if (!empty($request->input('institute_code'))) {
            $query->where('institute_code', $request->input('institute_code'));
        }
        if (!empty($request->input('department_code'))) {
            $query->where('department_code', $request->input('department_code'));
        }

        // Fetch the first matching record
        $existingRecord = $query->first();

        if ($existingRecord) {
            $updateResult = DB::table('acc_collection_disbursements_report')
                ->where('id', $existingRecord->id)
                ->update([
                    'date' => date('Y-m-d'),
                    // 'from_date' => date('Y-m-d',strtotime($request->input('from_date'))),
                    // 'to_date' => date('Y-m-d',strtotime($request->input('to_date'))),
                    'budget_year' => $request->input('budget_year'),
                    'audited_year' => $request->input('audited_year'),
                    'company_code' => $request->input('company_code'),
                    'institute_code' => $request->input('institute_code'),
                    'department_code' => $request->input('department_code'),

                    // Total Income Fields
                    'total_income_audited' => $request->input('total_income_audited'),
                    'total_income_budget' => $request->input('total_income_budget'),
                    'total_income_actual' => $request->input('total_income_actual'),
                    'total_income_projected' => $request->input('total_income_projected'),
                    'total_income_actual_projected' => $request->input('total_income_actual_projected'),
                    'total_income_surplus' => $request->input('total_income_surplus'),
                    'total_income_utilized' => $request->input('total_income_utilized'),
                    'total_income_page_no' => $request->input('total_income_page_no'),

                    // Salaries and Allowances Fields
                    'salaries_allowances_existing_audited' => $request->input('salaries_allowances_existing_audited'),
                    'salaries_allowances_vacant_audited' => $request->input('salaries_allowances_vacant_audited'),
                    'salaries_allowances_other_audited' => $request->input('salaries_allowances_other_audited'),

                    'salaries_allowances_existing_budget' => $request->input('salaries_allowances_existing_budget'),
                    'salaries_allowances_vacant_budget' => $request->input('salaries_allowances_vacant_budget'),
                    'salaries_allowances_other_budget' => $request->input('salaries_allowances_other_budget'),

                    'salaries_allowances_existing_actual' => $request->input('salaries_allowances_existing_actual'),
                    'salaries_allowances_vacant_actual' => $request->input('salaries_allowances_vacant_actual'),
                    'salaries_allowances_other_actual' => $request->input('salaries_allowances_other_actual'),

                    'salaries_allowances_existing_projected' => $request->input('salaries_allowances_existing_projected'),
                    'salaries_allowances_vacant_projected' => $request->input('salaries_allowances_vacant_projected'),
                    'salaries_allowances_other_projected' => $request->input('salaries_allowances_other_projected'),

                    'salaries_allowances_existing_actual_projected' => $request->input('salaries_allowances_existing_actual_projected'),
                    'salaries_allowances_vacant_actual_projected' => $request->input('salaries_allowances_vacant_actual_projected'),
                    'salaries_allowances_other_actual_projected' => $request->input('salaries_allowances_other_actual_projected'),

                    'salaries_allowances_existing_surplus' => $request->input('salaries_allowances_existing_surplus'),
                    'salaries_allowances_vacant_surplus' => $request->input('salaries_allowances_vacant_surplus'),
                    'salaries_allowances_other_surplus' => $request->input('salaries_allowances_other_surplus'),

                    'salaries_allowances_existing_utilized' => $request->input('salaries_allowances_existing_utilized'),
                    'salaries_allowances_vacant_utilized' => $request->input('salaries_allowances_vacant_utilized'),
                    'salaries_allowances_other_utilized' => $request->input('salaries_allowances_other_utilized'),

                    'salaries_allowances_existing_page_no' => $request->input('salaries_allowances_existing_page_no'),
                    'salaries_allowances_vacant_page_no' => $request->input('salaries_allowances_vacant_page_no'),
                    'salaries_allowances_other_page_no' => $request->input('salaries_allowances_other_page_no'),
                    'status' => 'Active',
                    'created_by' => $userprofile->emp_id
                ]);
            $insertId = $existingRecord->id;

            DB::table('acc_collection_disbursements_report_items')
                ->where('pabr_id', $insertId)
                ->delete();
            // return back()->with('status','Updated Successfully');
            $dynamicMessage = 'Updated Successfully';
        } else {

            $insertId = DB::table('acc_collection_disbursements_report')->insertGetId(
                [
                    'date' => date('Y-m-d'),
                    'from_date' => date('Y-m-d', strtotime($request->input('from_date_1'))),
                    'to_date' => date('Y-m-d', strtotime($request->input('to_date_1'))),
                    'budget_year' => $request->input('budget_year'),
                    'audited_year' => $request->input('audited_year'),
                    'company_code' => $request->input('company_code'),
                    'institute_code' => $request->input('institute_code'),
                    'department_code' => $request->input('department_code'),

                    // Total Income Fields
                    'total_income_audited' => $request->input('total_income_audited'),
                    'total_income_budget' => $request->input('total_income_budget'),
                    'total_income_actual' => $request->input('total_income_actual'),
                    'total_income_projected' => $request->input('total_income_projected'),
                    'total_income_actual_projected' => $request->input('total_income_actual_projected'),
                    'total_income_surplus' => $request->input('total_income_surplus'),
                    'total_income_utilized' => $request->input('total_income_utilized'),
                    'total_income_page_no' => $request->input('total_income_page_no'),

                    // Salaries and Allowances Fields
                    'salaries_allowances_existing_audited' => $request->input('salaries_allowances_existing_audited'),
                    'salaries_allowances_vacant_audited' => $request->input('salaries_allowances_vacant_audited'),
                    'salaries_allowances_other_audited' => $request->input('salaries_allowances_other_audited'),

                    'salaries_allowances_existing_budget' => $request->input('salaries_allowances_existing_budget'),
                    'salaries_allowances_vacant_budget' => $request->input('salaries_allowances_vacant_budget'),
                    'salaries_allowances_other_budget' => $request->input('salaries_allowances_other_budget'),

                    'salaries_allowances_existing_actual' => $request->input('salaries_allowances_existing_actual'),
                    'salaries_allowances_vacant_actual' => $request->input('salaries_allowances_vacant_actual'),
                    'salaries_allowances_other_actual' => $request->input('salaries_allowances_other_actual'),

                    'salaries_allowances_existing_projected' => $request->input('salaries_allowances_existing_projected'),
                    'salaries_allowances_vacant_projected' => $request->input('salaries_allowances_vacant_projected'),
                    'salaries_allowances_other_projected' => $request->input('salaries_allowances_other_projected'),

                    'salaries_allowances_existing_actual_projected' => $request->input('salaries_allowances_existing_actual_projected'),
                    'salaries_allowances_vacant_actual_projected' => $request->input('salaries_allowances_vacant_actual_projected'),
                    'salaries_allowances_other_actual_projected' => $request->input('salaries_allowances_other_actual_projected'),

                    'salaries_allowances_existing_surplus' => $request->input('salaries_allowances_existing_surplus'),
                    'salaries_allowances_vacant_surplus' => $request->input('salaries_allowances_vacant_surplus'),
                    'salaries_allowances_other_surplus' => $request->input('salaries_allowances_other_surplus'),

                    'salaries_allowances_existing_utilized' => $request->input('salaries_allowances_existing_utilized'),
                    'salaries_allowances_vacant_utilized' => $request->input('salaries_allowances_vacant_utilized'),
                    'salaries_allowances_other_utilized' => $request->input('salaries_allowances_other_utilized'),

                    'salaries_allowances_existing_page_no' => $request->input('salaries_allowances_existing_page_no'),
                    'salaries_allowances_vacant_page_no' => $request->input('salaries_allowances_vacant_page_no'),
                    'salaries_allowances_other_page_no' => $request->input('salaries_allowances_other_page_no'),
                    'status' => 'Active',
                    'created_by' => $userprofile->emp_id
                ]
            );

            $dynamicMessage = 'Added Successfully';
        }

        $maxId = DB::table('acc_collection_disbursements_report_items')->max('id');
        $nextId = $maxId + 1;

        foreach ($data['other_expenses_detail_group_acc'] as $key => $group_acc) {
            DB::table('acc_collection_disbursements_report_items')->insert(
                [
                    'id' => $nextId,
                    'budget_year' => $request->input('budget_year'),
                    'institute_code' => $request->input('institute_code'),
                    'pabr_id' => $insertId,
                    'other_expenses_detail_group_acc' => $group_acc,
                    'other_expenses_detail_group_acc_code' => $data['other_expenses_detail_group_acc_code'][$key],
                    'other_expenses_audited' => $data['other_expenses_audited'][$key],
                    'other_expenses_budget' => $data['other_expenses_budget'][$key],
                    'other_expenses_actual' => $data['other_expenses_actual'][$key],
                    'other_expenses_projected' => $data['other_expenses_projected'][$key],
                    'other_expenses_actual_projected' => $data['other_expenses_actual_projected'][$key],
                    'other_expenses_surplus' => $data['other_expenses_surplus'][$key],
                    'other_expenses_utilized' => $data['other_expenses_utilized'][$key],
                    'other_expenses_page_no' => $data['other_expenses_page_no'][$key],
                ]
            );

            $nextId++;
        }
        return back()->with('status', $dynamicMessage);
    }


    public function collectiondisbursementsreport_editheadwise_store(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $request->input('budget_year'))
            ->where('company_code', $request->input('company_code'));

        if (!empty($request->input('institute_code'))) {
            $query->where('institute_code', $request->input('institute_code'));
        }
        // if (!empty($request->input('department_code'))) {
        //     $query->where('department_code', $request->input('department_code'));
        // }

        // Fetch the first matching record
        $existingRecord = $query->first();

        $updateResult = DB::table('acc_collection_disbursements_report')
            ->where('id', $existingRecord->id)
            ->update([

                // Total Income Fields
                'total_income_proposed' => $request->input('total_income_proposed'),
                'total_income_draft' => $request->input('total_income_draft'),
                'total_income_audited' => $request->input('total_income_audited'),
                'total_income_budget' => $request->input('total_income_budget'),
                'total_income_actual' => $request->input('total_income_actual'),
                'total_income_projected' => $request->input('total_income_projected'),
                'total_income_actual_projected' => $request->input('total_income_actual_projected'),
                'total_income_surplus' => $request->input('total_income_surplus'),
                'total_income_utilized' => $request->input('total_income_utilized'),
                'total_income_page_no' => $request->input('total_income_page_no'),

                // Salaries and Allowances Fields
                'salaries_allowances_existing_proposed' => $request->input('salaries_allowances_existing_proposed'),
                'salaries_allowances_vacant_proposed' => $request->input('salaries_allowances_vacant_proposed'),
                'salaries_allowances_other_proposed' => $request->input('salaries_allowances_other_proposed'),

                'salaries_allowances_existing_draft' => $request->input('salaries_allowances_existing_draft'),
                'salaries_allowances_vacant_draft' => $request->input('salaries_allowances_vacant_draft'),
                'salaries_allowances_other_draft' => $request->input('salaries_allowances_other_draft'),

                'salaries_allowances_existing_budget' => $request->input('salaries_allowances_existing_budget'),
                'salaries_allowances_vacant_budget' => $request->input('salaries_allowances_vacant_budget'),
                'salaries_allowances_other_budget' => $request->input('salaries_allowances_other_budget'),

                'salaries_allowances_existing_audited' => $request->input('salaries_allowances_existing_audited'),
                'salaries_allowances_vacant_audited' => $request->input('salaries_allowances_vacant_audited'),
                'salaries_allowances_other_audited' => $request->input('salaries_allowances_other_audited'),

                'salaries_allowances_existing_actual' => $request->input('salaries_allowances_existing_actual'),
                'salaries_allowances_vacant_actual' => $request->input('salaries_allowances_vacant_actual'),
                'salaries_allowances_other_actual' => $request->input('salaries_allowances_other_actual'),

                'salaries_allowances_existing_projected' => $request->input('salaries_allowances_existing_projected'),
                'salaries_allowances_vacant_projected' => $request->input('salaries_allowances_vacant_projected'),
                'salaries_allowances_other_projected' => $request->input('salaries_allowances_other_projected'),

                'salaries_allowances_existing_actual_projected' => $request->input('salaries_allowances_existing_actual_projected'),
                'salaries_allowances_vacant_actual_projected' => $request->input('salaries_allowances_vacant_actual_projected'),
                'salaries_allowances_other_actual_projected' => $request->input('salaries_allowances_other_actual_projected'),

                'salaries_allowances_existing_surplus' => $request->input('salaries_allowances_existing_surplus'),
                'salaries_allowances_vacant_surplus' => $request->input('salaries_allowances_vacant_surplus'),
                'salaries_allowances_other_surplus' => $request->input('salaries_allowances_other_surplus'),

                'salaries_allowances_existing_utilized' => $request->input('salaries_allowances_existing_utilized'),
                'salaries_allowances_vacant_utilized' => $request->input('salaries_allowances_vacant_utilized'),
                'salaries_allowances_other_utilized' => $request->input('salaries_allowances_other_utilized'),

                'salaries_allowances_existing_page_no' => $request->input('salaries_allowances_existing_page_no'),
                'salaries_allowances_vacant_page_no' => $request->input('salaries_allowances_vacant_page_no'),
                'salaries_allowances_other_page_no' => $request->input('salaries_allowances_other_page_no'),
            ]);


        foreach ($data['child_id'] as $key => $group_acc) {
            DB::table('acc_collection_disbursements_report_items')
                ->where('id', $group_acc)
                ->update(
                    [
                        'other_expenses_budget_draft' =>  $data['other_expenses_budget_draft'][$key],
                        'other_expenses_budget' => $data['other_expenses_budget'][$key],
                        'other_expenses_audited' => $data['other_expenses_audited'][$key],
                        'other_expenses_actual' => $data['other_expenses_actual'][$key],
                        'other_expenses_projected' => $data['other_expenses_projected'][$key],
                        'other_expenses_actual_projected' => $data['other_expenses_actual_projected'][$key],
                        'other_expenses_surplus' => $data['other_expenses_surplus'][$key],
                        'other_expenses_utilized' => $data['other_expenses_utilized'][$key],
                        // 'other_expenses_page_no' => $data['other_expenses_page_no'][$key],
                    ]
                );
        }

        return back()->with('status', 'Updated Successfully');
    }



    // Collectiondisbursements Report Pdf
    public function collectiondisbursements_report_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $budget_year);

        if (!empty($r_institute_id)) {
            $query->where('institute_code', $r_institute_id);
        }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $report = $query->first();

        $reportItems = DB::table('acc_collection_disbursements_report_items')
            ->where('pabr_id', $report->id)
            ->orderby('other_expenses_detail_group_acc', 'asc')
            ->get();

        $data = [
            'report' => $report,
            'reportItems' => $reportItems
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collection Disbursements Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_report.pdf');
    }

    public function collectiondisbursements_report_6month_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $budget_year);

        if (!empty($r_institute_id)) {
            $query->where('institute_code', $r_institute_id);
        }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $report = $query->first();

        $reportItems = DB::table('acc_collection_disbursements_report_items')
            ->where('pabr_id', $report->id)
            ->orderby('other_expenses_detail_group_acc', 'asc')
            ->get();

        $data = [
            'report' => $report,
            'reportItems' => $reportItems
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_6month_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collection Disbursements 6 Month Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_6month_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_report.pdf');
    }

    public function collectiondisbursements_twoyear_report_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', '2023-24');

        if (!empty($r_institute_id)) {
            $query->where('institute_code', $r_institute_id);
        }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $report = $query->first();

        $query = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', '2024-25');

        if (!empty($r_institute_id)) {
            $query->where('institute_code', $r_institute_id);
        }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $report_2 = $query->first();

        $reportItems = DB::table('acc_collection_disbursements_report_items')
            ->select(
                'other_expenses_detail_group_acc',
                DB::raw("SUM(CASE WHEN budget_year = '2023-24' THEN other_expenses_budget ELSE 0 END) as budget_previous_year"),
                DB::raw("SUM(CASE WHEN budget_year = '2024-25' THEN other_expenses_budget ELSE 0 END) as budget_next_year"),
                DB::raw("SUM(CASE WHEN budget_year = '2023-24' THEN other_expenses_actual_projected ELSE 0 END) as actual_projected_previous_year"),
            )
            ->where('institute_code', $r_institute_id)
            ->groupBy('other_expenses_detail_group_acc')
            ->orderBy('other_expenses_detail_group_acc', 'asc')
            ->get();

        // dd($reportItems);
        // $reportItems = DB::table('acc_collection_disbursements_report_items')
        // ->where('institute_code', $r_institute_id)->where('budget_year', '2023-24')
        //                 ->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC','asc')
        //                 ->get();


        $reportItems_2 = DB::table('acc_collection_disbursements_report_items')
            ->where('institute_code', $r_institute_id)->where('budget_year', '2024-25')
            ->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
            ->get();

        $data = [
            'report' => $report,
            'reportItems' => $reportItems,
            'report_2' => $report_2,
            'reportItems_2' => $reportItems_2
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_twoyear_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collection Disbursements 2 Year Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_twoyear_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_report.pdf');
    }

    public function collectiondisbursements_report_top_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $report = DB::select("
        select budget_year,
        sum(total_income_audited) as total_income_audited,
        sum(total_income_budget) as total_income_budget,
        sum(total_income_actual) as total_income_actual,
        sum(total_income_projected) as total_income_projected,
        sum(total_income_actual_projected) as total_income_actual_projected,
        sum(total_income_surplus) as total_income_surplus,
        sum(salaries_allowances_existing_audited) as salaries_allowances_existing_audited,
        sum(salaries_allowances_vacant_audited) as salaries_allowances_vacant_audited,
        sum(salaries_allowances_other_audited) as salaries_allowances_other_audited,
        sum(salaries_allowances_existing_budget) as salaries_allowances_existing_budget,
        sum(salaries_allowances_vacant_budget) as salaries_allowances_vacant_budget,
        sum(salaries_allowances_other_budget) as salaries_allowances_other_budget,
        sum(salaries_allowances_existing_actual) as salaries_allowances_existing_actual,
        sum(salaries_allowances_vacant_actual) as salaries_allowances_vacant_actual,
        sum(salaries_allowances_other_actual) as salaries_allowances_other_actual,
        sum(salaries_allowances_existing_projected) as salaries_allowances_existing_projected,
        sum(salaries_allowances_vacant_projected) as salaries_allowances_vacant_projected,
        sum(salaries_allowances_other_projected) as salaries_allowances_other_projected,
        sum(salaries_allowances_existing_actual_projected) as salaries_allowances_existing_actual_projected,
        sum(salaries_allowances_vacant_actual_projected) as salaries_allowances_vacant_actual_projected,
        sum(salaries_allowances_other_actual_projected) as salaries_allowances_other_actual_projected,
        sum(salaries_allowances_existing_surplus) as salaries_allowances_existing_surplus,
        sum(salaries_allowances_vacant_surplus) as salaries_allowances_vacant_surplus,
        sum(salaries_allowances_other_surplus) as salaries_allowances_other_surplus
        from acc_collection_disbursements_report where budget_year = ?
        group by budget_year
        ", [$budget_year]);

        // dd($report);
        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }
        // if (!empty($r_department_id)) {
        //     $query->where('department_code', $r_department_id);
        // }

        $pabrIds = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $budget_year)
            ->pluck('id') // Change 'id' to the correct column name if necessary
            ->toArray();

        $reportItems = DB::select("
        select
        other_expenses_detail_group_acc,
        sum(other_expenses_audited) as other_expenses_audited,
        sum(other_expenses_budget) as other_expenses_budget,
        sum(other_expenses_actual) as other_expenses_actual,
        sum(other_expenses_projected) as other_expenses_projected,
        sum(other_expenses_actual_projected) as other_expenses_actual_projected,
        sum(other_expenses_surplus) as other_expenses_surplus
        from acc_collection_disbursements_report_items where pabr_id in (" . implode(',', $pabrIds) . ")
        group by other_expenses_detail_group_acc order by other_expenses_detail_group_acc");

        $data = [
            'report' => $report,
            'reportItems' => $reportItems,
            'budget_year' => $budget_year
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_top_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collectiondisbursements Top Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_top_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_top_report.pdf');
    }

    public function collectiondisbursements_report_top_6month_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $report = DB::select("
        select
        budget_year,
        sum(total_income_audited) as total_income_audited,
        sum(total_income_budget) as total_income_budget,
        sum(total_income_actual) as total_income_actual,
        sum(total_income_projected) as total_income_projected,
        sum(total_income_actual_projected) as total_income_actual_projected,
        sum(total_income_surplus) as total_income_surplus,
        sum(salaries_allowances_existing_audited) as salaries_allowances_existing_audited,
        sum(salaries_allowances_vacant_audited) as salaries_allowances_vacant_audited,
        sum(salaries_allowances_other_audited) as salaries_allowances_other_audited,
        sum(salaries_allowances_existing_budget) as salaries_allowances_existing_budget,
        sum(salaries_allowances_vacant_budget) as salaries_allowances_vacant_budget,
        sum(salaries_allowances_other_budget) as salaries_allowances_other_budget,
        sum(salaries_allowances_existing_actual) as salaries_allowances_existing_actual,
        sum(salaries_allowances_vacant_actual) as salaries_allowances_vacant_actual,
        sum(salaries_allowances_other_actual) as salaries_allowances_other_actual,
        sum(salaries_allowances_existing_projected) as salaries_allowances_existing_projected,
        sum(salaries_allowances_vacant_projected) as salaries_allowances_vacant_projected,
        sum(salaries_allowances_other_projected) as salaries_allowances_other_projected,
        sum(salaries_allowances_existing_actual_projected) as salaries_allowances_existing_actual_projected,
        sum(salaries_allowances_vacant_actual_projected) as salaries_allowances_vacant_actual_projected,
        sum(salaries_allowances_other_actual_projected) as salaries_allowances_other_actual_projected,
        sum(salaries_allowances_existing_surplus) as salaries_allowances_existing_surplus,
        sum(salaries_allowances_vacant_surplus) as salaries_allowances_vacant_surplus,
        sum(salaries_allowances_other_surplus) as salaries_allowances_other_surplus
        from acc_collection_disbursements_report where budget_year = ?
        group by budget_year
", [$budget_year]);

        // dd($report);
        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }
        // if (!empty($r_department_id)) {
        //     $query->where('department_code', $r_department_id);
        // }

        $pabrIds = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', $budget_year)
            ->pluck('id') // Change 'id' to the correct column name if necessary
            ->toArray();

        $reportItems = DB::select("
        select
        other_expenses_detail_group_acc,
        sum(other_expenses_audited) as other_expenses_audited,
        sum(other_expenses_budget) as other_expenses_budget,
        sum(other_expenses_actual) as other_expenses_actual,
        sum(other_expenses_projected) as other_expenses_projected,
        sum(other_expenses_actual_projected) as other_expenses_actual_projected,
        sum(other_expenses_surplus) as other_expenses_surplus
        from acc_collection_disbursements_report_items where pabr_id in (" . implode(',', $pabrIds) . ")
        group by other_expenses_detail_group_acc order by other_expenses_detail_group_acc");

        $data = [
            'report' => $report,
            'reportItems' => $reportItems,
            'budget_year' => $budget_year
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_top_6month_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collection Disbursements Top 6 Month Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_report_top_6month_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_top_report.pdf');
    }


    public function collectiondisbursements_twoyear_top_report_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $report = DB::select("
        select
        budget_year,
        sum(total_income_audited) as total_income_audited,
        sum(total_income_budget) as total_income_budget,
        sum(total_income_actual) as total_income_actual,
        sum(total_income_projected) as total_income_projected,
        sum(total_income_actual_projected) as total_income_actual_projected,
        sum(total_income_surplus) as total_income_surplus,
        sum(salaries_allowances_existing_audited) as salaries_allowances_existing_audited,
        sum(salaries_allowances_vacant_audited) as salaries_allowances_vacant_audited,
        sum(salaries_allowances_other_audited) as salaries_allowances_other_audited,
        sum(salaries_allowances_existing_budget) as salaries_allowances_existing_budget,
        sum(salaries_allowances_vacant_budget) as salaries_allowances_vacant_budget,
        sum(salaries_allowances_other_budget) as salaries_allowances_other_budget,
        sum(salaries_allowances_existing_actual) as salaries_allowances_existing_actual,
        sum(salaries_allowances_vacant_actual) as salaries_allowances_vacant_actual,
        sum(salaries_allowances_other_actual) as salaries_allowances_other_actual,
        sum(salaries_allowances_existing_projected) as salaries_allowances_existing_projected,
        sum(salaries_allowances_vacant_projected) as salaries_allowances_vacant_projected,
        sum(salaries_allowances_other_projected) as salaries_allowances_other_projected,
        sum(salaries_allowances_existing_actual_projected) as salaries_allowances_existing_actual_projected,
        sum(salaries_allowances_vacant_actual_projected) as salaries_allowances_vacant_actual_projected,
        sum(salaries_allowances_other_actual_projected) as salaries_allowances_other_actual_projected,
        sum(salaries_allowances_existing_surplus) as salaries_allowances_existing_surplus,
        sum(salaries_allowances_vacant_surplus) as salaries_allowances_vacant_surplus,
        sum(salaries_allowances_other_surplus) as salaries_allowances_other_surplus
        from acc_collection_disbursements_report
        where budget_year = ? group by budget_year
", ["2023-24"]);

        $report_2 = DB::select("
        select
        budget_year,
        sum(total_income_audited) as total_income_audited,
        sum(total_income_budget) as total_income_budget,
        sum(total_income_actual) as total_income_actual,
        sum(total_income_projected) as total_income_projected,
        sum(total_income_actual_projected) as total_income_actual_projected,
        sum(total_income_surplus) as total_income_surplus,
        sum(salaries_allowances_existing_audited) as salaries_allowances_existing_audited,
        sum(salaries_allowances_vacant_audited) as salaries_allowances_vacant_audited,
        sum(salaries_allowances_other_audited) as salaries_allowances_other_audited,
        sum(salaries_allowances_existing_budget) as salaries_allowances_existing_budget,
        sum(salaries_allowances_vacant_budget) as salaries_allowances_vacant_budget,
        sum(salaries_allowances_other_budget) as salaries_allowances_other_budget,
        sum(salaries_allowances_existing_actual) as salaries_allowances_existing_actual,
        sum(salaries_allowances_vacant_actual) as salaries_allowances_vacant_actual,
        sum(salaries_allowances_other_actual) as salaries_allowances_other_actual,
        sum(salaries_allowances_existing_projected) as salaries_allowances_existing_projected,
        sum(salaries_allowances_vacant_projected) as salaries_allowances_vacant_projected,
        sum(salaries_allowances_other_projected) as salaries_allowances_other_projected,
        sum(salaries_allowances_existing_actual_projected) as salaries_allowances_existing_actual_projected,
        sum(salaries_allowances_vacant_actual_projected) as salaries_allowances_vacant_actual_projected,
        sum(salaries_allowances_other_actual_projected) as salaries_allowances_other_actual_projected,
        sum(salaries_allowances_existing_surplus) as salaries_allowances_existing_surplus,
        sum(salaries_allowances_vacant_surplus) as salaries_allowances_vacant_surplus,
        sum(salaries_allowances_other_surplus) as salaries_allowances_other_surplus
        from acc_collection_disbursements_report
        where budget_year = ?
        group by budget_year
", ["2024-25"]);

        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }
        // if (!empty($r_department_id)) {
        //     $query->where('department_code', $r_department_id);
        // }

        $pabrIds = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', '2023-24')
            ->pluck('id') // Change 'id' to the correct column name if necessary
            ->toArray();

        $pabrIds_2 = DB::table('acc_collection_disbursements_report')
            ->where('budget_year', '2024-25')
            ->pluck('id') // Change 'id' to the correct column name if necessary
            ->toArray();

        $reportItems = DB::table('acc_collection_disbursements_report_items')
            ->select(
                'other_expenses_detail_group_acc',
                DB::raw("SUM(CASE WHEN budget_year = '2023-24' THEN other_expenses_budget ELSE 0 END) as budget_previous_year"),
                DB::raw("SUM(CASE WHEN budget_year = '2024-25' THEN other_expenses_budget ELSE 0 END) as budget_next_year"),
                DB::raw("SUM(CASE WHEN budget_year = '2023-24' THEN other_expenses_actual_projected ELSE 0 END) as actual_projected_previous_year"),
            )
            ->groupBy('other_expenses_detail_group_acc')
            ->orderBy('other_expenses_detail_group_acc', 'asc')
            ->get();

        $reportItems_2 = DB::select("
        select
        other_expenses_detail_group_acc,
        sum(other_expenses_audited) as other_expenses_audited,
        sum(other_expenses_budget) as other_expenses_budget,
        sum(other_expenses_actual) as other_expenses_actual,
        sum(other_expenses_projected) as other_expenses_projected,
        sum(other_expenses_actual_projected) as other_expenses_actual_projected,
        sum(other_expenses_surplus) as other_expenses_surplus
        from acc_collection_disbursements_report_items where pabr_id in (" . implode(',', $pabrIds_2) . ")
        group by other_expenses_detail_group_acc");

        $data = [
            'report' => $report,
            'report_2' => $report_2,
            'reportItems' => $reportItems,
            'reportItems_2' => $reportItems_2,
            'budget_year' => $budget_year
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_twoyear_top_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Collection Disbursements Top 2 Year Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_reports.collectiondisbursements_twoyear_top_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('collectiondisbursements_top_report.pdf');
    }

    // Budget Performance
    public function BudgetPerformanceCreate(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $budget_group_account_listing = [];

        $show_edit = false;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = $request->from_date;
            $to_date = $request->to_date;

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $report = DB::table('acc_budget_perf_capital_expenditure')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'))
                // ->where(function($query) use ($request) {
                // $query->where('department_code', $request->department_code)
                //->orWhere('institute_code', $request->institute_code);
                // })
                ->first();

            if (!empty($report)) {
                $show_edit = true;
                $budget_group_account_listing = DB::table('acc_budget_perf_capital_expenditure')
                    ->where('budget_year', $request->input('budget_year'))
                    ->where('company_code', $request->input('company_code'))
                    ->get();
            } else {
                $show_edit = false;
                $budget_group_account_listing = DB::table('acc_institute')->get();
            }
            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();

        }
        return view(
            'accounts.finance.annual_budget.budget_performance.create',
            compact(
                'report',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_department_id',
                'show_edit',
                'facultyOld',
                'projectOld',
                'from_date',
                'to_date',
                'budget_year',
                'budget_group_account_listing'
            )
        );
    }

    public function BudgetPerformancePdf(Request $request)
    {
        $paboe = DB::table('acc_budget_perf_capital_expenditure as cebp')
            ->select('*')
            ->get();

        $data = [
            'paboe' => $paboe
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_performance.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Budget Performance.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_performance.pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('budget_performance.pdf');
    }


    public function BudgetPerformance_projection_Pdf(Request $request)
    {
        $paboe = DB::table('acc_budget_perf_capital_expenditure as cebp')
            ->select('*')
            ->get();
        $data = [
            'paboe' => $paboe
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_performance.projection_pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Budget Performance Projection.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_performance.projection_pdf', $data)->setPaper('a4', 'landscape');

        // return $pdf->stream('budget_performance_projection_pdf.pdf');
    }


    public function BudgetPerformanceStore(Request $request)
    {
        $data = $request->all();
        $nextId = DB::table('acc_budget_perf_capital_expenditure')->max('id') + 1;

        foreach ($data['other_expenses_institute'] as $key => $value) {
            DB::table('acc_budget_perf_capital_expenditure')->insert([
                'id' => $nextId,
                'company_code' => $data['company_code_1'],
                'from_date' => date('Y-m-d', strtotime($data['from_date_1'])),
                'to_date' => date('Y-m-d', strtotime($data['to_date_1'])),
                'budget_year' => $data['budget_year'],
                'date' => $data['next_year_budget'][$key],
                'other_expenses_institute' => $data['other_expenses_institute'][$key],
                'other_expenses_budget' => $data['other_expenses_budget'][$key],
                'other_expenses_actual' => $data['other_expenses_actual'][$key],
                'other_expenses_projected' => $data['other_expenses_projected'][$key],
                'other_expenses_actual_projected' => $data['other_expenses_actual_projected'][$key],
                'other_expenses_surplus' => $data['other_expenses_surplus'][$key],
                'other_expenses_utilized' => $data['other_expenses_utilized'][$key],
            ]);

            $nextId++;
        }
        return redirect()->route('budgetperformace-create')->with('message', 'Budget Performance Capital Expenditure Created');
    }


    public function BudgetPerformance_report(Request $request)
    {
        $report_data_list = [];
        $r_comp_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;

        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_acc_code)->first();
            if ($get_sub_gl_old_ids) {
                $old_gl_ids = [];
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($get_sub_gl_old_ids->$column_name) {
                        $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                    }
                }
            }
            // GET SUB GL ACC OLD IDS

            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $r_comp_code = $request->comp_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;
            $report_data_list = [];
        }
        return view(
            'accounts.finance.annual_budget.budget_reports.collectiondisbursements_report',
            compact(
                'report_data_list',
                'r_comp_code',
                'r_project_id',
                'r_faculty_id',
                'r_institute_id',
                'r_department_id',
                'from_date',
                'to_date'
            )
        );
    }


    public function CollectionUploadCreate(Request $request)
    {
        $bank_statement_data_list = [];
        $r_comp_code = null;
        $r_assign_bank_branch = null;
        $r_assign_bank = null;
        $from_date = null;
        $to_date = null;

        if (isset($request->submitbtn)) {
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $r_comp_code = $request->comp_code;
            $r_assign_bank_branch = $request->assign_bank_branch;
            $r_assign_bank = $request->assign_bank;
            $bank_statement_data_list = DB::select("select
            to_date('" . $from_date . "')-1 as transaction_date,
            to_date('1992-01-01') as value_date,
            '' as instrument_no,
            '' as document_no,
            '' as pv_no,
            '' as post_instrument_no,
            (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
            ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr,
            nvl(sum(dr),0)-nvl(sum(cr),0) as balance,
            'Opening' as descriptions
            from acc_banks_statement a
            where
            (a.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
            AND (a.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
            AND (a.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
            AND TRUNC(a.transaction_date) < '" . $from_date . "'
            having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
            union all
            select
            transaction_date,
            value_date,
            instrument_no,
            document_no,
            pv_no,
            post_instrument_no,
            dr,
            cr,
            sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
            descriptions
            from acc_banks_statement ab
            where
            (ab.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
            AND (ab.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
            AND (ab.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
            AND TRUNC(ab.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
            ORDER BY
            transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");
        }

        return view(
            'accounts.finance.annual_budget.collection_upload.collectionUploadForm',
            compact(
                'bank_statement_data_list',
                'r_assign_bank_branch',
                'r_assign_bank',
                'r_comp_code',
                'from_date',
                'to_date'
            )
        );
    }

    public function BudgetPerformanceUpload(Request $request)
    {
        // Store the file in the 'collection_report' folder within the public path
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('collection_report');
        $file->move($destinationPath, $fileName);

        // Save file path in database
        $filePath = 'collection_report/' . $fileName;

        $record = DB::table('ACC_FINANCE_BUDGET_EXCEL')
            ->where('file_type', $request->file_type)
            ->first();

        if ($record) {
            // Record exists, update it
            DB::table('ACC_FINANCE_BUDGET_EXCEL')
                ->where('file_type', $request->file_type)
                ->update(['file_path' => $fileName]);
        } else {
            // Record does not exist, insert new record
            DB::table('ACC_FINANCE_BUDGET_EXCEL')->insert([
                'file_path' => $fileName,
                'file_type' => $request->file_type
            ]);
        }

        return back()
            ->with('success', 'File Uploaded successfully.');
    }


    // Proposed Annual Budget Statement Start

    public function proposedAnnualBudgetStatementCreate(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;
        $get_emp_data = DB::table('employees')->where('emp_id', $login_userid)->first();

        // if (in_array($login_userid, [1002899,1005211])) {

        //         $institutes = DB::table('acc_institute')
        //             ->select('*')
        //             ->get();
        // } else {
        //     $institutes = DB::table('acc_institute')
        //     ->select('*')
        //     ->where('institute_code', $get_emp_data->ums_institute)
        //     ->get();
        // }

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];

            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = $request->from_date;
            $to_date = $request->to_date;

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $editedResults = DB::table('annual_budget_statement')
                ->where('budget_year', $budget_year)
                ->get();

            if ($editedResults->isNotEmpty()) {
                $results = $editedResults;
                $show_edit = true;
            } else {
                $results = DB::table('proposed_annual_budget_items')
                    ->select('sub_gl_acc_title', 'institute_code', DB::raw('SUM(total_budget_amount) as total_budget_amount'))
                    ->where('budget_year', $budget_year)
                    ->where('budget_group_acc_code', 'BGCE0001')
                    ->groupBy('sub_gl_acc_title', 'institute_code')
                    ->get();
                $show_edit = false;
            }

            // Get unique institute codes
            $institutes = $results->pluck('institute_code')->unique()->values();

            // Group by sub_gl_acc_title
            $groupedResults = $results->groupBy('sub_gl_acc_title');
            // dd($report); 
        }

        return view('accounts.finance.annual_budget.proposed_annual_budget_statement.create', compact(
            'report',
            'reportItems',
            'r_comp_code',
            'r_institute_id',
            'r_department_id',
            'show_edit',
            'facultyOld',
            'projectOld',
            'from_date',
            'results',
            'groupedResults',
            'institutes',
            'to_date',
            'budget_year'
        ));
    }


    public function proposedAnnualBudgetStatementStore(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        $budgetYear = $request->budget_year;
        $amounts = $request->input('amounts', []);

        foreach ($amounts as $subGlAccTitle => $institutes) {
            foreach ($institutes as $instituteCode => $amount) {
                DB::table('annual_budget_statement')->updateOrInsert(
                    [
                        'company_code' => $request->input('company_code_1'),
                        'budget_year' => $budgetYear,
                        'sub_gl_acc_title' => $subGlAccTitle,
                        'institute_code' => $instituteCode,
                    ],
                    [
                        'total_budget_amount' => $amount,
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return back()->with('status', 'Budget items updated successfully.');
    }

    public function proposedAnnualBudgetStatementPdf(Request $request)
    {
        $budget_year = '2024-25';
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('proposed_annual_budget_items')
            ->select('institute_code')
            ->where('budget_year', $budget_year);

        $data = $query->groupBy('institute_code')
            ->get();

        $query3 = DB::table('proposed_annual_budget_items')
            ->select('sub_gl_acc_title')
            ->where('budget_year', $budget_year);

        $data2 = $query3->groupBy('sub_gl_acc_title')
            ->take(11)
            ->orderby('sub_gl_acc_title', 'asc')
            ->get();

        $query4 = DB::table('proposed_annual_budget_items')
            ->select('sub_gl_acc_title')
            ->where('budget_year', $budget_year);

        $data3 = $query4->groupBy('sub_gl_acc_title')
            ->take(11)
            ->skip(11)
            ->orderby('sub_gl_acc_title', 'asc')
            ->get();

        $query2 = DB::table('proposed_annual_budget_items')
            ->select('sub_gl_acc_title', 'institute_code', 'budget_year', DB::raw('SUM(total_budget_amount) as total_budget_amount'))
            ->where('budget_year', $budget_year);

        $data2 = $query2->groupBy('sub_gl_acc_title', 'institute_code', 'budget_year')->get();

        $editedResults = DB::table('annual_budget_statement')
            ->where('budget_year', $budget_year)
            ->get();

        if ($editedResults->isNotEmpty()) {
            $results = $editedResults;
        } else {
            $results = DB::table('proposed_annual_budget_items')
                ->select('sub_gl_acc_title', 'institute_code', DB::raw('SUM(total_budget_amount) as total_budget_amount'))
                ->where('budget_year', $budget_year)
                ->where('budget_group_acc_code', 'BGCE0001')
                ->groupBy('sub_gl_acc_title', 'institute_code')
                ->get();
        }

        // Get unique institute codes
        $institutes = $results->pluck('institute_code')->unique()->values();

        // Group by sub_gl_acc_title
        $groupedResults = $results->groupBy('sub_gl_acc_title');
        // dd($groupedResults);
        // $data = DB::select('select sub_gl_acc_title,institute_code,budget_year,sum(total_budg   et_amount) from proposed_annual_budget_items where budget_year = "2024-25" group by sub_gl_acc_title,institute_code,budget_year');

        // $institutes = DB::table('proposed_annual_budget_items')
        //     ->select('institute_code')
        //     ->groupBy('institute_code')
        //     ->get();

        $data = [
            'data' => $data,
            'data2' => $data2,
            'data3' => $data3,
            'results' => $results,
            'groupedResults' => $groupedResults,
            // 'groupedResults_ins' => $groupedResults_ins,
            'institutes' => $institutes,
            'budget_year' => $budget_year,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.proposed_annual_budget_statement.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Proposed Annual Budget Statement Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::LoadView('accounts.finance.annual_budget.proposed_annual_budget_statement.pdf', $data)->setPaper('a4', 'Landscape');

        // return $pdf->stream('proposed_annual_budget_statement_report.pdf');
    }

    // Proposed Annual Budget Statement End




    // Other Operating Income Report
    public function Other_operating_income_report(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $query = DB::table('annual_budget_o_income')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            // if (!empty($r_institute_id)) {
            //     $query->where('institute_code', $r_institute_id);
            // }
            // if (!empty($r_department_id)) {
            //     $query->where('department_code', $r_department_id);
            // }

            $report = $query->first();

            if (!empty($report)) {
                $show_edit = true;
                $reportItems = DB::table('annual_budget_o_income')
                    ->get();
            } else {
                $show_edit = false;
            }
        }

        $annual_budget_o_income = DB::table('annual_budget_o_income')->get();
        $hostel_income = DB::table('acc_budget_other_op_income')->where('category', 'hostel_income')->get();
        $other_fee_income = DB::table('acc_budget_other_op_income')->where('category', 'other_fee_income')->get();
        $other_op_income = DB::table('acc_budget_other_op_income')->where('category', 'other_op_income')->get();

        $hostel_income_edit = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'hostel_income')->get();
        $other_fee_income_edit = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'other_fee_income')->get();
        $other_op_income_edit = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'other_op_income')->get();

        return view('accounts.finance.annual_budget.other_operating_income.other_operating_income_report', compact(
            'report',
            'reportItems',
            'r_comp_code',
            'r_institute_id',
            'r_department_id',
            'show_edit',
            'facultyOld',
            'projectOld',
            'from_date',
            'to_date',
            'budget_year',
            'hostel_income',
            'other_fee_income',
            'other_op_income',
            'hostel_income_edit',
            'other_fee_income_edit',
            'other_op_income_edit',
        ));
    }

    public function Other_operating_income_store(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        // Check if the record already exists
        // $existingRecord = DB::table('acc_collection_disbursements_report')
        //     ->where('budget_year', $request->input('budget_year'))
        //     ->where('company_code', $request->input('company_code'))
        //     ->where('institute_code', $request->input('institute_code'))
        //     ->where('department_code', $request->input('department_code'))
        //     ->first();

        $query = DB::table('annual_budget_o_income')
            ->where('budget_year', $request->input('budget_year'))
            ->where('company_code', $request->input('company_code'));

        //    if (!empty($request->input('department_code'))) {
        //       $query->where('department_code', $request->input('department_code'));
        // }

        // Fetch the first matching record
        $existingRecord = $query->first();

        if ($existingRecord) {
            foreach ($data['title'] as $key => $title) {
                $updateResult = DB::table('annual_budget_o_income')
                    ->where('id', $data['id'][$key])
                    ->update([
                        'from_date' => date('Y-m-d', strtotime($request->input('from_date'))),
                        'to_date' => date('Y-m-d', strtotime($request->input('to_date'))),
                        'budget_year' => $request->input('budget_year'),
                        'company_code' => $request->input('company_code'),
                        'title' => $title,
                        'pre_budget_income' => $data['pre_budget_income'][$key],
                        'actual_income' => $data['actual_income'][$key],
                        'budget_income' => $data['budget_income'][$key],
                        'surplus' => $data['surplus'][$key],
                        'percentage' => $data['percentage'][$key],
                        'status' => 'Active',
                        'updated_by' => auth()->user()->emp_id,
                        'updated_at' => date('Y-m-d'),
                    ]);
            }

            $insertId = $existingRecord->id;

            // return back()->with('status','Updated Successfully');
            $dynamicMessage = 'Updated Successfully';
        } else {
            foreach ($data['title'] as $key => $title) {
                DB::table('annual_budget_o_income')->insert(
                    [
                        'from_date' => date('Y-m-d', strtotime($request->input('from_date_1'))),
                        'to_date' => date('Y-m-d', strtotime($request->input('to_date_1'))),
                        'budget_year' => $request->input('budget_year'),
                        'company_code' => $request->input('company_code'),
                        'title' => $title,
                        'pre_budget_income' => $data['pre_budget_income'][$key],
                        'actual_income' => $data['actual_income'][$key],
                        'budget_income' => $data['budget_income'][$key],
                        'surplus' => $data['surplus'][$key],
                        'percentage' => $data['percentage'][$key],
                        'category' => $data['category'][$key],
                        'status' => 'Active',
                        'created_by' => auth()->user()->emp_id,
                        'created_at' => date('Y-m-d'),
                    ]
                );
            }

            $dynamicMessage = 'Added Successfully';
        }

        return back()->with('status', $dynamicMessage);
    }

    public function Other_operating_income_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('annual_budget_o_income')
            ->where('budget_year', $budget_year);

        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }
        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $reports = $query->first();

        $reportItems = DB::table('annual_budget_o_income')->orderBy('id', 'asc')->get();

        $hostel_incomes = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'hostel_income')->orderBy('id', 'asc')->get();
        $other_fee_incomes = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'other_fee_income')->orderBy('id', 'asc')->get();
        $other_op_incomes = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->where('category', 'other_op_income')->orderBy('id', 'asc')->get();

        $pre_budget_incomes_sum = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->sum('pre_budget_income');
        $actual_income_sum = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->sum('actual_income');
        $budget_income_sum = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->sum('budget_income');
        $surplus_sum = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->sum('surplus');
        $percentage_sum = DB::table('annual_budget_o_income')->where('budget_year', $budget_year)->sum('percentage');

        $data = [
            'hostel_incomes' => $hostel_incomes,
            'other_fee_incomes' => $other_fee_incomes,
            'other_op_incomes' => $other_op_incomes,
            'pre_budget_incomes_sum' => $pre_budget_incomes_sum,
            'actual_income_sum' => $actual_income_sum,
            'budget_income_sum' => $budget_income_sum,
            'surplus_sum' => $surplus_sum,
            'percentage_sum' => $percentage_sum,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.other_operating_income.other_operating_income_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Other Operating Income Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.other_operating_income.other_operating_income_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('other_operating_income_report_pdf.pdf');
    }

    //End Other Operating Income Report




    // Other Non Operating Income Report
    public function Other_non_operating_income_report(Request $request)
    {
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $query = DB::table('annual_budget_n_o_income')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query->where('department_code', $r_department_id);
            }

            $report = $query->first();

            if (!empty($report)) {
                $show_edit = true;
                $reportItems = DB::table('annual_budget_non_operating_income_items')->where('pabnoi_id', $report->id)
                    ->get();
            } else {
                $show_edit = false;
            }
        }

        // $annual_budget_n_o_income = DB::table('annual_budget_n_o_income')->where('company_code', $r_comp_code)->where('budget_year', $budget_year)->get();
        // $annual_budget_n_o_income_items = DB::table('annual_budget_n_o_income_items')->where('pabnoi_id', $annual_budget_n_o_income->id)->where('company_code', $r_comp_code)->where('budget_year', $budget_year)->get();

        return view('accounts.finance.annual_budget.other_non_operating_income.other_non_operating_income_report', compact(
            'report',
            'reportItems',
            'r_comp_code',
            'r_institute_id',
            'r_department_id',
            'show_edit',
            'facultyOld',
            'projectOld',
            'from_date',
            'to_date',
            'budget_year',
            // 'annual_budget_n_o_income',
            // 'annual_budget_n_o_income_items',
        ));
    }


    public function Other_non_operating_income_store(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        // $getIdAnnualBudgetONIncome = DB::table('annual_budget_n_o_income')->insertGetId([
        //     'company_code' => $request->input('company_code'),
        //     'budget_year' => $request->input('budget_year'),
        //     'from_date' => Carbon::parse($request->input('from_date'))->format('Y-m-d'),
        //     'to_date' => Carbon::parse($request->input('to_date'))->format('Y-m-d'),
        //     'status' => 'Active',
        //     'created_by' => $userprofile->emp_id,
        //     'created_at' => Carbon::now(),

        // ]);

        // if (isset($getIdAnnualBudgetONIncome)) {
        //     foreach ($request->keyIndex as $key => $value) {


        //         DB::table('annual_budget_non_operating_income_items')->insert([
        //             'pabnoi_id'        => $getIdAnnualBudgetONIncome,
        //             'description'      => $request->description[$key] ?? null,
        //             'pre_budget_income' => $request->pre_budget_income[$key] ?? null,
        //             'actual_income'    => $request->actual_income[$key] ?? null,
        //             'budget_income'    => $request->budget_income[$key] ?? null,
        //             'surplus'          => $request->surplus[$key] ?? null,
        //             'percentage'       => $request->percentage[$key] ?? null,
        //             'status'           => 'active',
        //             'created_by'       => auth()->id(),
        //             'updated_by'       => auth()->id(),
        //             'created_at'       => Carbon::now(),
        //             'updated_at'       => Carbon::now(),
        //         ]);
        //     }
        //     $dynamicMessage = 'Added Successfully';
        // }

        $query = DB::table('annual_budget_n_o_income')
            ->where('budget_year', $request->input('budget_year'))
            ->where('company_code', $request->input('company_code'));

        $existingRecord = $query->first();

        if ($existingRecord) {
            DB::table('annual_budget_n_o_income')
                ->where('id', $existingRecord->id)
                ->update([
                    'company_code' => $request->input('company_code'),
                    'budget_year' => $request->input('budget_year'),
                    'from_date' => Carbon::parse($request->input('from_date'))->format('Y-m-d'),
                    'to_date' => Carbon::parse($request->input('to_date'))->format('Y-m-d'),
                    'status' => 'Active',
                    'updated_by' => $userprofile->emp_id,
                    'updated_at' => Carbon::now(),
                ]);

            $insertId = $existingRecord->id;

            // Purane child records delete kar do
            DB::table('annual_budget_non_operating_income_items')->where('pabnoi_id', $insertId)->delete();

            $dynamicMessage = 'Updated Successfully';
        } else {
            $insertId = DB::table('annual_budget_n_o_income')->insertGetId([
                'company_code' => $request->input('company_code'),
                'budget_year' => $request->input('budget_year'),
                'from_date' => Carbon::parse($request->input('from_date'))->format('Y-m-d'),
                'to_date' => Carbon::parse($request->input('to_date'))->format('Y-m-d'),
                'status' => 'Active',
                'created_by' => $userprofile->emp_id,
                'created_at' => Carbon::now(),
            ]);

            $dynamicMessage = 'Added Successfully';
        }

        // Ab naye child records insert karo
        foreach ($data['description'] as $key => $description) {
            DB::table('annual_budget_non_operating_income_items')->insert([
                'pabnoi_id' => $insertId, // Foreign key reference
                'description' => $description,
                'pre_budget_income' => $data['pre_budget_income'][$key] ?? 0,
                'actual_income' => $data['actual_income'][$key] ?? 0,
                'budget_income' => $data['budget_income'][$key] ?? 0,
                'surplus' => $data['surplus'][$key] ?? 0,
                'percentage' => $data['percentage'][$key] ?? 0,
                'status' => 'Active',
                'created_by' => $userprofile->emp_id,
                'created_at' => Carbon::now(),
            ]);
        }

        return back()->with('status', $dynamicMessage);
    }


    public function Other_non_operating_income_delete($id)
    {
        // Check if record exists
        $income = DB::table('annual_budget_non_operating_income_items')->where('id', $id)->first();

        if ($income) {
            DB::table('annual_budget_non_operating_income_items')->where('id', $id)->delete();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function Other_non_operating_income_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('annual_budget_n_o_income')
            ->where('budget_year', $budget_year);

        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }

        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $reports = $query->first();
        $reportItems = DB::table('annual_budget_non_operating_income_items')->where('pabnoi_id', $reports->id)->orderBy('id', 'asc')->get();

        $pre_budget_incomes_sum = DB::table('annual_budget_non_operating_income_items')->sum('pre_budget_income');
        $actual_income_sum = DB::table('annual_budget_non_operating_income_items')->sum('actual_income');
        $budget_income_sum = DB::table('annual_budget_non_operating_income_items')->sum('budget_income');
        $surplus_sum = DB::table('annual_budget_non_operating_income_items')->sum('surplus');
        $percentage_sum = DB::table('annual_budget_non_operating_income_items')->sum('percentage');

        $data = [
            'reports' => $reports,
            'reportItems' => $reportItems,
            'pre_budget_incomes_sum' => $pre_budget_incomes_sum,
            'actual_income_sum' => $actual_income_sum,
            'budget_income_sum' => $budget_income_sum,
            'surplus_sum' => $surplus_sum,
            'percentage_sum' => $percentage_sum,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.other_non_operating_income.other_non_operating_income_report_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Other Non Operating Income Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.other_non_operating_income.other_non_operating_income_report_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('other_non_operating_income_report_pdf.pdf');
    }

    public function Other_non_operating_income_top_pdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $query = DB::table('annual_budget_n_o_income')
            ->where('budget_year', $budget_year);

        // if (!empty($r_institute_id)) {
        //     $query->where('institute_code', $r_institute_id);
        // }

        if (!empty($r_department_id)) {
            $query->where('department_code', $r_department_id);
        }

        // Fetch the first matching record
        $reports = $query->first();

        $reportItems = DB::table('annual_budget_non_operating_income_items')->orderBy('id', 'asc')->get();

        $pre_budget_incomes_sum = DB::table('annual_budget_non_operating_income_items')->sum('pre_budget_income');
        $actual_income_sum = DB::table('annual_budget_non_operating_income_items')->sum('actual_income');
        $budget_income_sum = DB::table('annual_budget_non_operating_income_items')->sum('budget_income');
        $surplus_sum = DB::table('annual_budget_non_operating_income_items')->sum('surplus');
        $percentage_sum = DB::table('annual_budget_non_operating_income_items')->sum('percentage');

        $data = [
            'reportItems' => $reportItems,
            'pre_budget_incomes_sum' => $pre_budget_incomes_sum,
            'actual_income_sum' => $actual_income_sum,
            'budget_income_sum' => $budget_income_sum,
            'surplus_sum' => $surplus_sum,
            'percentage_sum' => $percentage_sum,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.other_non_operating_income.other_non_operating_income_report_top_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Other Non Operating Income Top Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.other_non_operating_income.other_non_operating_income_report_top_pdf', $data)->setPaper('a4', 'portrait');

        // return $pdf->stream('other_non_operating_income_report_top_pdf.pdf');
    }

    //End Other Non Operating Income Report


    //Routine Start

    public function transactionRoutine(Request $request)
    {
        return view('routine.routine');
    }

    public function transactionRoutineDelete()
    {
        $previousYearStartDate = \Carbon\Carbon::now()->startOfYear()->addMonths(6)->startOfMonth(); // July 1st of the previous year
        $currentDate = \Carbon\Carbon::now();
        $message = 'Routine Has Been Deleted';

        $transactionRoutineDelete = DB::table('transactions_drcr_ums')
            ->whereBetween('transaction_date', [
                $previousYearStartDate->format('Y-m-d'),
                $currentDate->format('Y-m-d')
            ])->delete();

        return response()->json(['success' => true, 'data' => $transactionRoutineDelete, 'message' => $message]);
    }

    public function transactionRoutineInsert(Request $request)
    {
        try {
            $message = 'Routine Has Been Done';

            $fromDate = date('Y-m-d', strtotime($request->from_date));
            $toDate = date('Y-m-d', strtotime($request->to_date));

            $transactionRoutineDelete = DB::table('transactions_drcr_ums')
                ->whereBetween('transaction_date', [
                    $fromDate,
                    $toDate
                ])->delete();

            $transactionRoutineInsert = DB::table('transactions_drcr_ums')->insertUsing(
                [
                    'ledger_type',
                    'project_id',
                    'faculty_id',
                    'department_id',
                    'program_id',
                    'transaction_date',
                    'transaction_id',
                    'student_id',
                    'trans_student_id',
                    'issued_voucher_no',
                    'cheque_no',
                    'detail_account_id',
                    'detail_narration',
                    'voucher_type',
                    'dr',
                    'cr'
                ],
                DB::table('drcr_transactions')
                    ->select(
                        'ledger_type',
                        'project_id',
                        'faculty_id',
                        'department_id',
                        'program_id',
                        'transaction_date',
                        'transaction_id',
                        'student_id',
                        'trans_student_id',
                        'issued_voucher_no',
                        'cheque_no',
                        'detail_account_id',
                        'detail_narration',
                        'voucher_type',
                        'dr',
                        'cr'
                    )
                    ->whereBetween('transaction_date', [$fromDate, $toDate])
            );

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    //Routine End



    //Budget Admission Report

    public function BudgetAdmissionCreate(Request $request)
    {
        $budget_program_listing = [];
        $report = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        $khi = DB::table('students_enrollment_report')->where('project_short_name', 'MC')->count();
        $isl = DB::table('students_enrollment_report')->where('project_short_name', 'IC')->count();

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $budget_program_listing = DB::table('students_enrollment_report')
                ->select('program_id', 'program_short_name')
                ->where('project_id', $projectOld)
                ->where('faculty_id', $facultyOld)
                ->groupBy('program_id', 'program_short_name')
                ->get();

            $query = DB::table('annual_budget_admissions')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report = $query->first();

            if (!empty($report)) {
                $show_edit = true;
                $reportItems = DB::table('annual_budget_admissions_items')
                    ->where('paba_id', $report->id)
                    ->orderby('programs', 'asc')
                    ->get();
            } else {
                $show_edit = false;
            }
            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();
        }
        return view(
            'accounts.finance.annual_budget.budget_admission_reports.budget_admission',
            compact(
                'budget_program_listing',
                'report',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_department_id',
                'show_edit',
                'facultyOld',
                'projectOld',
                'from_date',
                'to_date',
                'budget_year',
                'khi',
                'isl',
            )
        );
    }

    public function BudgetAdmissionStore(Request $request)
    {
        $data = $request->all();
        $userprofile = $request->session()->get('userinfo');

        // Check if the record already exists
        // $existingRecord = DB::table('acc_collection_disbursements_report')
        //     ->where('budget_year', $request->input('budget_year'))
        //     ->where('company_code', $request->input('company_code'))
        //     ->where('institute_code', $request->input('institute_code'))
        //     ->where('department_code', $request->input('department_code'))
        //     ->first();

        $query = DB::table('annual_budget_admissions')
            ->where('budget_year', $request->input('budget_year'))
            ->where('company_code', $request->input('company_code'));

        if (!empty($request->input('institute_code'))) {
            $query->where('institute_code', $request->input('institute_code'));
        }
        if (!empty($request->input('department_code'))) {
            $query->where('department_code', $request->input('department_code'));
        }

        // Fetch the first matching record
        $existingRecord = $query->first();

        if ($existingRecord) {
            $updateResult = DB::table('annual_budget_admissions')
                ->where('id', $existingRecord->id)
                ->update([
                    // 'date' => date('Y-m-d'),
                    'company_code' => $request->input('company_code'),
                    'from_date' => date('Y-m-d', strtotime($request->input('from_date'))),
                    'to_date' => date('Y-m-d', strtotime($request->input('to_date'))),
                    'budget_year' => $request->input('budget_year'),
                    'institute_code' => $request->input('institute_code'),
                    'status' => 'Active',
                    'updated_by' => $userprofile->emp_id,
                    'updated_at' => Carbon::now(),
                ]);
            $insertId = $existingRecord->id;

            DB::table('annual_budget_admissions_items')
                ->where('paba_id', $insertId)
                ->delete();
            // return back()->with('status','Updated Successfully');
            $dynamicMessage = 'Updated Successfully';
        } else {

            $insertId = DB::table('annual_budget_admissions')->insertGetId(
                [
                    // 'date' => date('Y-m-d'),
                    'company_code' => $request->input('company_code'),
                    'from_date' => date('Y-m-d', strtotime($request->input('from_date_1'))),
                    'to_date' => date('Y-m-d', strtotime($request->input('to_date_1'))),
                    'budget_year' => $request->input('budget_year'),
                    'institute_code' => $request->input('institute_code'),
                    'status' => 'Active',
                    'created_by' => $userprofile->emp_id,
                    'created_at' => Carbon::now(),
                ]
            );

            $dynamicMessage = 'Added Successfully';
        }

        $maxId = DB::table('annual_budget_admissions_items')->max('id');
        $nextId = $maxId + 1;

        foreach ($data['budget_admission'] as $key => $budget_admission) {
            DB::table('annual_budget_admissions_items')->insert(
                [
                    'id' => $nextId,
                    'paba_id' => $insertId,
                    'budget_year' => $request->input('budget_year'),
                    'institute_code' => $request->input('institute_code'),
                    'programs_id' => $data['programs_id'][$key],
                    'programs' => $data['programs'][$key],
                    'budget_fall' => $data['budget_fall'][$key],
                    'budget_spring' => $data['budget_spring'][$key],
                    'budget_admission' => $budget_admission,
                    'actual_fall' => $data['actual_fall'][$key],
                    'projected_spring' => $data['projected_spring'][$key],
                    'actual_projected' => $data['actual_projected'][$key],
                    'increase' => $data['increase'][$key],
                    'decrease' => $data['decrease'][$key],
                    'fee_fall' => $data['fee_fall'][$key],
                    'fee_spring' => $data['fee_spring'][$key],
                    'spring_1st_semester' => $data['spring_1st_semester'][$key],
                    'total' => $data['total'][$key],
                    'surplus_fall' => $data['surplus_fall'][$key],
                    'surplus_spring' => $data['surplus_spring'][$key],
                    'created_by' => $userprofile->emp_id,
                    'created_at' => Carbon::now(),
                ]
            );

            $nextId++;
        }

        return back()->with('status', $dynamicMessage);
    }

    public function budgetAdmissionPdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;
        $institute_name = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();

        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        $report = DB::table('annual_budget_admissions')
            ->where('budget_year', $budget_year)
            ->where('institute_code', $r_institute_id)
            ->pluck('id')
            ->toArray();

        $reportItems = DB::table('annual_budget_admissions_items')->where('paba_id', $report)->get();

        $data = [
            'report' => $report,
            'reportItems' => $reportItems,
            'budget_year' => $budget_year,
            'institute_name' => $institute_name,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_admission_reports.budget_admission_report_pdf', $data)
            ->setPaper('a3', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Budget Admission Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_admission_reports.budget_admission_report_pdf', $data)->setPaper('a3', 'landscape');

        // return $pdf->stream('budget_admission_report.pdf');
    }

    public function budgetAdmissionTopPdf(Request $request)
    {
        $budget_year = $request->pdf_report_budget_year;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;
        $institute_name = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();


        $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
        $facultyCode = $institute ? $institute->faculty_code : null;
        $projectCode = $institute ? $institute->project_code : null;

        $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
        $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

        $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
        $projectOld = $project ? $project->old_project_id : null;

        // $report = DB::table('annual_budget_admissions')->where('budget_year', $budget_year)->where('institute_code', $r_institute_id)->get();

        // $report = DB::table('annual_budget_admissions')
        //     ->where('budget_year', $budget_year)
        //     ->where('institute_code', $r_institute_id)
        //     ->pluck('id')
        //     ->toArray();

        // $reports = DB::table('annual_budget_admissions')->get();
        // // dd($reports);
        // $reportItems = DB::table('annual_budget_admissions_items')->whereIn('paba_id', $reports->id)->get();

        $reports = DB::table('annual_budget_admissions')->get();

        $data = [
            // 'report' => $report,
            'reports' => $reports,
            // 'reportItems' => $reportItems,
            'budget_year' => $budget_year,
            'institute_name' => $institute_name,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\PDF::loadView('accounts.finance.annual_budget.budget_admission_reports.budget_admission_report_top_pdf', $data)
            ->setPaper('a3', 'landscape')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true);

        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_text(750, 18, "Page {PAGE_NUM} of {PAGE_COUNT}", null, 10, array(0, 0, 0));

        return $pdf->stream('Budget Admission Report.pdf');

        // $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.annual_budget.budget_admission_reports.budget_admission_report_top_pdf', $data)->setPaper('a3', 'landscape');

        // return $pdf->stream('budget_admission_report.pdf');
    }




    // Employee Budget Institute Start

    public function AnnualBudgetEmployeeInstitute(Request $request)
    {
        $emp_id = $request->input('emp_id');

        $users = DB::table('employees')->where('emp_status', 'Active')->get();
        $companies = DB::table('acc_companies')->get();
        $institutes = DB::table('acc_institute')->select('institute_code', 'institute_name')->get();
        $emp_institutes = DB::table('employees_institute')
            ->join('acc_institute', 'employees_institute.institute_code', '=', 'acc_institute.institute_code')
            ->select('employees_institute.id', 'acc_institute.institute_code', 'acc_institute.institute_name', 'employees_institute.emp_id')
            ->get();
        $olddepartments = DB::table('departments')->get();
        $departments = DB::table('acc_department')->get();
        $designations = DB::table('emp_designation')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_employee_institute.budget_employee_institute',
            compact(
                'users',
                'projects',
                'companies',
                'institutes',
                'emp_institutes',
                'name_title',
                'departments',
                'designations',
                'olddepartments',
            )
        );
    }

    public function AnnualBudgetEmployeeAssignInstitute(Request $request)
    {
        // Check if already assigned
        $exists = DB::table('employees_institute')
            ->where('emp_id', $request->emp_id)
            ->where('institute_code', $request->institute_code)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Employee Already Assigned To This Institute.'
            ]);
        }

        // Insert new assignment
        DB::table('employees_institute')->insert([
            'emp_id' => $request->emp_id,
            'institute_code' => $request->institute_code,
            'created_by' => auth()->user()->emp_id,
            'created_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee Successfully Assigned To This Institute.'
        ]);
    }


    public function AnnualBudgetEmployeeDeleteInstitute(Request $request)
    {
        $deleted = DB::table('employees_institute')
            ->where('id', $request->id)
            ->delete();

        return response()->json(['success' => $deleted]);
    }

    public function GetEmployeeInstitutes($emp_id)
    {
        $assigned = DB::table('employees_institute')
            ->join('acc_institute', 'employees_institute.institute_code', '=', 'acc_institute.institute_code')
            ->where('employees_institute.emp_id', $emp_id)
            ->select('employees_institute.id', 'acc_institute.institute_code', 'acc_institute.institute_name', 'employees_institute.emp_id')
            ->get();

        $unassigned = DB::table('acc_institute')
            ->whereNotIn('institute_code', function ($query) use ($emp_id) {
                $query->select('institute_code')
                    ->from('employees_institute')
                    ->where('emp_id', $emp_id);
            })
            ->get();

        return response()->json([
            'assigned' => $assigned,
            'unassigned' => $unassigned
        ]);
    }

    // Employee Budget Institute End








    // Employee Budget Department Start

    public function AnnualBudgetEmployeeDepartment(Request $request)
    {
        $emp_id = $request->input('emp_id');

        $users = DB::table('employees')->where('emp_status', 'Active')->get();
        $companies = DB::table('acc_companies')->get();
        $departments_list = DB::table('acc_department')->select('department_code', 'department_name')->get();
        $emp_departments = DB::table('employees_department')
            ->join('acc_department', 'employees_department.department_code', '=', 'acc_department.department_code')
            ->select('employees_department.id', 'acc_department.department_code', 'acc_department.department_name', 'employees_department.emp_id')
            ->get();
        $olddepartments = DB::table('departments')->get();
        $departments = DB::table('acc_department')->get();
        $designations = DB::table('emp_designation')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();

        return view(
            'accounts.finance.annual_budget.proposed_annual_budget_employee_department.budget_employee_department',
            compact(
                'users',
                'projects',
                'companies',
                'emp_departments',
                'name_title',
                'departments',
                'departments_list',
                'designations',
                'olddepartments',
            )
        );
    }

    public function AnnualBudgetEmployeeAssignDepartment(Request $request)
    {
        // Check if already assigned
        $exists = DB::table('employees_department')
            ->where('emp_id', $request->emp_id)
            ->where('department_code', $request->department_code)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Employee Already Assigned To This Department.'
            ]);
        }

        // Insert new assignment
        DB::table('employees_department')->insert([
            'emp_id' => $request->emp_id,
            'department_code' => $request->department_code,
            'created_by' => auth()->user()->emp_id,
            'created_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee Successfully Assigned To This Department.'
        ]);
    }


    public function AnnualBudgetEmployeeDeleteDepartment(Request $request)
    {
        $deleted = DB::table('employees_department')
            ->where('id', $request->id)
            ->delete();

        return response()->json(['success' => $deleted]);
    }

    public function GetEmployeeDepartment($emp_id)
    {
        $assigned = DB::table('employees_department')
            ->join('acc_department', 'employees_department.department_code', '=', 'acc_department.department_code')
            ->where('employees_department.emp_id', $emp_id)
            ->select('employees_department.id', 'acc_department.department_code', 'acc_department.department_name', 'employees_department.emp_id')
            ->get();

        $unassigned = DB::table('acc_department')
            ->whereNotIn('department_code', function ($query) use ($emp_id) {
                $query->select('department_code')
                    ->from('employees_department')
                    ->where('emp_id', $emp_id);
            })
            ->get();

        return response()->json([
            'assigned' => $assigned,
            'unassigned' => $unassigned
        ]);
    }

    // Employee Budget Department End




    // Annual Budget Performance Draft Sart
    public function AnnualBudgetPerformanceReport(Request $request)
    {
        $report = [];
        $report2 = [];
        $reportItems = [];
        $r_comp_code = null;
        $r_institute_id = null;
        $r_department_id = null;
        $budget_year = null;
        $from_date = null;
        $to_date = null;
        $facultyOld = null;
        $projectOld = null;
        $show_edit = false;

        if (isset($request->submitbtn)) {
            $report = [];
            $reportItems = [];
            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $budget_year = $request->budget_year;
            $r_comp_code = $request->company_code;
            $r_institute_id = $request->institute_code;
            $r_department_id = $request->department_code;
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            $institute = DB::table('acc_institute')->where('institute_code', $r_institute_id)->first();
            $facultyCode = $institute ? $institute->faculty_code : null;
            $projectCode = $institute ? $institute->project_code : null;

            $faculty = DB::table('acc_faculties')->where('faculty_code', $facultyCode)->first();
            $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

            $project = DB::table('acc_operating_units')->where('project_code', $projectCode)->first();
            $projectOld = $project ? $project->old_project_id : null;

            $query = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $request->input('budget_year'))
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report = $query->first();

            $get_current_year = DB::table('acc_financial_year')
                ->where('financial_year', $budget_year)
                ->first();

            $previous_code = $get_current_year->financial_year_code - 1;
            $get_current_year_1 = DB::table('acc_financial_year')
                ->where('financial_year_code', $previous_code)
                ->first();
            $query2 = DB::table('acc_collection_disbursements_report')
                ->where('budget_year', $get_current_year_1->financial_year)
                ->where('company_code', $request->input('company_code'));

            if (!empty($r_institute_id)) {
                $query2->where('institute_code', $r_institute_id);
            }
            if (!empty($r_department_id)) {
                $query2->where('department_code', $r_department_id);
            }

            // Fetch the first matching record
            $report2 = $query2->first();

            if (!empty($report)) {
                $show_edit = true;
                $reportItems = DB::table('acc_collection_disbursements_report_items')
                    ->where('pabr_id', $report->id)
                    ->orderby('OTHER_EXPENSES_DETAIL_GROUP_ACC', 'asc')
                    ->get();
            } else {
                $show_edit = false;
            }

            //         $report_data_list = DB::table('acc_collection_disbursements_report')
            // ->where('budget_year', $request->input('budget_year'))
            // ->where('company_code', $request->input('company_code'))
            // ->where('institute_code', $request->input('institute_code'))
            // ->where('department_code', $request->input('department_code'))
            // ->first();
        }

        return view(
            'accounts.finance.annual_budget.budget_performance_draft.budget_performance_draft',
            compact(
                'report',
                'report2',
                'reportItems',
                'r_comp_code',
                'r_institute_id',
                'r_department_id',
                'show_edit',
                'facultyOld',
                'projectOld',
                'from_date',
                'to_date',
                'budget_year'
            )
        );
    }
}
