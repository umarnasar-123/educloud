<?php

namespace App\Http\Controllers\SuperAdmin\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrDashboardController extends Controller
{
    public function hrDashboard()
    {

        $projects = DB::select("select count(project_id) project from projects where project_status='Active'");

        $all_emp = DB::select("select count(emp_id) emp from employees where emp_status='Active'");

        //dd($projects);
        return view('super_admin.hr.hr_dashboard')->with(['projects' => $projects[0], 'all_emp' => $all_emp[0]]);
    }
}
