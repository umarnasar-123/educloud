<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SummerVacationController extends Controller
{
    public function svList()
    {
        $sv = DB::table('summer_vacation')
            ->join('faculties', 'summer_vacation.faculty_id', '=', 'faculties.faculty_id')
            ->select('summer_vacation.*', 'faculties.faculty')
            ->get();

        return view("summer_vacation.sv_listing")->with(['sv' => $sv]);
    }

    public function svCreate()
    {

        $faculties = DB::table('faculties')->select('*')->get();

        return view("summer_vacation.sv_form")->with(['faculties' => $faculties]);
    }

    public function svSave(Request $request)
    {

        $post['FACULTY_ID'] = $request->input('sv_faculty');
        $post['VACATION_TYPE'] = $request->input('sv_type');
        $post['FROM_DATE'] = $request->input('start_date');
        $post['TO_DATE'] = $request->input('end_date');
        $post['TOTAL_DAYS'] = $request->input('noOfDays');
        $post['CREATED_BY'] = $request->input('userinfo')->emp_id;

        DB::table('summer_vacation')->insert($post);

        $emp = DB::table('employees')
            ->select('emp_id', 'faculty_id')
            ->where('faculty_id', $post['FACULTY_ID'])
            ->where('category', 'Teaching')
            ->where('emp_status', 'Active')
            ->get();

        $update = [];

        foreach ($emp as $row) {
            $update['VACATION'] = 'Yes';
            $update['VACATION_DAYS'] = $post['TOTAL_DAYS'];

            DB::table('employee_leaves_entitled')->where('emp_id', $row->emp_id)->update($update);
        }

        return redirect('/hr/sv/list')->with(['status' => 'Vacations Updated Successfully.']);
    }
}
