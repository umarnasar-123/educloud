<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class superadminController extends Controller
{
    public function superAdminDashboard(Request $request)
    {
        $input = $request->only('id');

        //$input=$request->all();
        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        if (isset($input['id'])) {
            $emp_id = base64_decode($input['id']);
        } else {
            $emp_id = $userprofile->emp_id;
        }

        $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $emp_id . "'");
        $vaccine = DB::table('emp_vaccination')->select('*')->where('emp_id', $emp_id)->count();

        return view('super_admin.super_admin_dashboard.dashboard')->with(['user_profile' => $user_profile[0], 'vaccine' => $vaccine]);
    }

    public function heirarchy()
    {
        $employees = DB::table('employees')->where('emp_status', 'Active')->get();

        return view('Admin.heirarchy', compact('employees'));
    }
    public function heirarchyGet(Request $request)
    {
        $emp_code = $request->emp_code;
        if (!isset($emp_code)) {
            return response()->json([
                'status' => false,
                'message' => 'select employee first'
            ]);
        }
        $emp = DB::table('employees')->where('emp_status', 'Active')->get();
        if ($request->type == 'pcra') {

            $levels = DB::table('acc_hierarchy')->where('emp_id', $emp_code)->get();
        } else if ($request->type == 'loi') {
            $levels = DB::table('loi_hierarchy')->where('emp_id', $emp_code)->get();
        } else if ($request->type == 'fa') {
            $levels = DB::table('fa_hierarchy')->where('emp_id', $emp_code)->get();
        } else if ($request->type == 'rfr') {
            $levels = DB::table('acc_rfr_hierarchy')->where('emp_id', $emp_code)->get();
        }

        return response()->json([
            'status' => true,
            'levels' => $levels,
            'emp' => $emp
        ]);
    }
    public function heirarchyUpdate(Request $request)
    {

        $emp = DB::table('employees')->where('emp_status', 'Active')->get();
        //  dd()

        if (isset($request->emp_code)) {
            // dd($request->all());

            if ($request->hierarchy == 'pcra') {

                DB::statement("
            MERGE INTO acc_hierarchy target
            USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
            ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
            WHEN MATCHED THEN
                UPDATE SET target.level_id = source.level_id
            WHEN NOT MATCHED THEN
                INSERT (emp_id, level_no, level_id)
                VALUES (source.emp_id, source.level_no, source.level_id)
        ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 1,
                    'level_id' => $request->level_1,
                ]);
                DB::statement("
        MERGE INTO acc_hierarchy target
        USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
        ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
        WHEN MATCHED THEN
            UPDATE SET target.level_id = source.level_id
        WHEN NOT MATCHED THEN
            INSERT (emp_id, level_no, level_id)
            VALUES (source.emp_id, source.level_no, source.level_id)
    ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 2,
                    'level_id' => $request->level_2,
                ]);
                DB::statement("
    MERGE INTO acc_hierarchy target
    USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
    ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
    WHEN MATCHED THEN
        UPDATE SET target.level_id = source.level_id
    WHEN NOT MATCHED THEN
        INSERT (emp_id, level_no, level_id)
        VALUES (source.emp_id, source.level_no, source.level_id)
", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 3,
                    'level_id' => $request->level_3,
                ]);
            } else if ($request->hierarchy == 'loi') {
                // $levels = DB::table('loi_hierarchy')->where('emp_id', $request->emp_code)->get();
                DB::statement("
                MERGE INTO loi_hierarchy target
                USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
                ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
                WHEN MATCHED THEN
                    UPDATE SET target.level_id = source.level_id
                WHEN NOT MATCHED THEN
                    INSERT (emp_id, level_no, level_id)
                    VALUES (source.emp_id, source.level_no, source.level_id)
            ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 1,
                    'level_id' => $request->level_1,
                ]);
            } else if ($request->hierarchy == 'fa') {

                DB::statement("
                MERGE INTO fa_hierarchy target
                USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
                ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
                WHEN MATCHED THEN
                    UPDATE SET target.level_id = source.level_id
                WHEN NOT MATCHED THEN
                    INSERT (emp_id, level_no, level_id)
                    VALUES (source.emp_id, source.level_no, source.level_id)
            ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 1,
                    'level_id' => $request->level_1,
                ]);
                DB::statement("
            MERGE INTO fa_hierarchy target
            USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
            ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
            WHEN MATCHED THEN
                UPDATE SET target.level_id = source.level_id
            WHEN NOT MATCHED THEN
                INSERT (emp_id, level_no, level_id)
                VALUES (source.emp_id, source.level_no, source.level_id)
        ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 2,
                    'level_id' => $request->level_2,
                ]);
                DB::statement("
        MERGE INTO fa_hierarchy target
        USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
        ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
        WHEN MATCHED THEN
            UPDATE SET target.level_id = source.level_id
        WHEN NOT MATCHED THEN
            INSERT (emp_id, level_no, level_id)
            VALUES (source.emp_id, source.level_no, source.level_id)
    ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 3,
                    'level_id' => $request->level_3,
                ]);
            } else if ($request->hierarchy == 'rfr') {

                DB::statement("
                MERGE INTO acc_rfr_hierarchy target
                USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
                ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
                WHEN MATCHED THEN
                    UPDATE SET target.level_id = source.level_id
                WHEN NOT MATCHED THEN
                    INSERT (emp_id, level_no, level_id)
                    VALUES (source.emp_id, source.level_no, source.level_id)
            ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 1,
                    'level_id' => $request->level_1,
                ]);
                DB::statement("
            MERGE INTO acc_rfr_hierarchy target
            USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
            ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
            WHEN MATCHED THEN
                UPDATE SET target.level_id = source.level_id
            WHEN NOT MATCHED THEN
                INSERT (emp_id, level_no, level_id)
                VALUES (source.emp_id, source.level_no, source.level_id)
        ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 2,
                    'level_id' => $request->level_2,
                ]);
                DB::statement("
        MERGE INTO acc_rfr_hierarchy target
        USING (SELECT :emp_id AS emp_id, :level_no AS level_no, :level_id AS level_id FROM dual) source
        ON (target.emp_id = source.emp_id AND target.level_no = source.level_no)
        WHEN MATCHED THEN
            UPDATE SET target.level_id = source.level_id
        WHEN NOT MATCHED THEN
            INSERT (emp_id, level_no, level_id)
            VALUES (source.emp_id, source.level_no, source.level_id)
    ", [
                    'emp_id' => $request->emp_code,
                    'level_no' => 3,
                    'level_id' => $request->level_3,
                ]);
            }
        } else {
            return view('Admin.heirarchy', compact('employees'))->with(['error' => 'Heirachy update failed']);
        }
        $employees = DB::table('employees')->where('emp_status', 'Active')->get();

        // return view('Admin.heirarchy',compact('employees'));
        return view('Admin.heirarchy', compact('employees'))->with(['status' => 'Heirachy update successfully']);
    }

    public function logs()
    {
        $lists = DB::table('ums_logs')->join('employees', 'employees.emp_id', '=', 'ums_logs.emp_id')->select('employees.emp_name', 'ums_logs.*')->get();
        return view('Admin.ums_log', compact('lists'));
    }
}
