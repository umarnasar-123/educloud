<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganogramController extends Controller
{
    public function organogram()
    {
        return view('organogram.organo');
    }

    public function organogramAjax(Request $request)
    {

        $empId = $request->input('orgId');

        $getEmpHierarchy = DB::table('leave_hierarchy as lh')
            ->join('employees as e', 'lh.emp_id', '=', 'e.emp_id')
            ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
            ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
            ->select(
                'e.emp_id',
                'e.emp_name',
                'e.designation_id',
                'ed.designation_id',
                'ed.designation',
                'dept.department_name as department',
                'dept.department_id',
                'lh.emp_id',
                'lh.level_id',
                'lh.level_no',
                'lh.id'
            )
            ->where('lh.emp_id', '=', $empId)
            ->orderByDesc('lh.id')
            ->get();

        //dd($getEmpHierarchy);
        return response()->json($getEmpHierarchy);
    }
}
