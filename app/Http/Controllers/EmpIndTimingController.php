<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeesTiming;
use App\Models\Employee;
use App\Models\Faculties;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;

class EmpIndTimingController extends Controller
{
    //
    public function index(Request $request)
    {
        $posts = [];
        $employees = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
            ->where('e.emp_status', 'Active')
            ->orderBy('e.emp_name','ASC')
            ->get();

        return view("emp_indivisual_timing.emp_indivisual_timing_index", compact('posts', 'employees'));
    }

    public function searchempind(Request $request)
    {
        $search = $request->input('searchemp');

        $employee = Employee::where('emp_id', $search)->with('department', 'designation', 'project', 'faculty')->first();

        $employees = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
            ->where('e.emp_status', 'Active')
            ->orderBy('e.emp_name','ASC')
            ->get();

        if (isset($employee->father_name)) {
            if ($employee->gender == "Female" && $employee->marital_status == "Married") {
                $e_status = 'W/O';
            } elseif ($employee->gender == "Female") {
                $e_status = 'D/O';
            } else {
                $e_status = 'S/O';
            }
        } else {
            $e_status = '';
            $father_name = '';
        }

        Session::forget('employee_id');

        Session::put('employee_id', $search);



        $posts = EmployeesTiming::select('*')

            ->where('emp_id', $search)

            ->orderBy('sno', 'ASC')

            ->get();


        return view("emp_indivisual_timing.emp_indivisual_timing_index", compact('posts', 'employee', 'e_status', 'employees'));
    }

    public function edit($id)
    {
        // dd(Session::get('employee_id'));
        $emp_id = Session::get('employee_id');
        $program = EmployeesTiming::where('sno', $id)->where('emp_id', $emp_id)->first();
        //    print_r($program);die;

        return view("emp_indivisual_timing.emp_indivisual_timing_edit", ['program' => $program]);
    }

    public function update(Request $request, $id)

    {
// dd(1);
        $request->validate([
            //Project Required For Weekdays 
            // 'project_id.*' => function ($attribute, $value, $fail) use ($request) {
            //     $index = explode('.', $attribute)[1]; 
            //     if (!in_array($request->day_name[$index], ['Saturday', 'Sunday']) && empty($value)) {
            //         $fail('The project field is required for weekdays.');
            //     }
            // },


            'project_id.*' => 'required',
            'time_in.*' => 'required|string|date_format:H:i',
            'time_out.*' => 'required|string|date_format:H:i',
        ]);
        
        $is_default = $request->is_default;
        $day_names = $request->day_name;
        $time_inn = $request->time_in;
        $time_outt = $request->time_out;
        $project_idd = $request->project_id;
        $logged_in_user = auth()->user()->emp_id; 
        $current_time = now(); 
        
        foreach ($day_names as $x => $day_name) {
            $day_id = $x + 1;
            $time_in = $time_inn[$x];
            $time_out = $time_outt[$x];
            $project_id = $project_idd[$x];
        
            $data = [
                'PROJECT_ID' => $project_id,
                'DAY_NAME' => $day_name,
                'TIME_IN' => $time_in,
                'TIME_OUT' => $time_out,
            ];
        
            if ($is_default == 1) {
                $data['CREATED_DATE'] = $current_time;
                $data['CREATED_BY'] = $logged_in_user;
            } else {
                $data['UPDATED_DATE'] = $current_time;
                $data['UPDATED_BY'] = $logged_in_user;
            }
        
            DB::table('EMPLOYEES_TIMINGS')->updateOrInsert(
                ['EMP_ID' => $id, 'SNO' => $day_id],
                $data
            );
        }
        

        return redirect()->back()->with('success', 'Employee Time In & Time Out Updated Successfully');
    }




    public function empTimingFacultyWise(Request $request)
    {
        $faculty_id = $request->session()->get('userinfo')->faculty_id;
        $project_id = $request->session()->get('userinfo')->project_id;
        $posts = [];

       

        /*if($emp_id == '1003902') {
            $employees = DB::table('employees')
                ->select('emp_id', 'emp_name')
                ->where('project_id', $project_id)
                ->orderBy('emp_name', 'ASC')
                ->get();
        } else if ($emp_id == '1004867'){
            $employees = DB::table('employees e')
                ->join('departments d', 'e.department_id', '=', 'd.department_id')
                ->select('e.emp_id', 'e.emp_name', 'hod', 'd.department_name')
                ->where('e.department_id', $otherDetails->department_id)
                ->where('e.hod', $emp_id)
                ->get();
        } else {
            $employees = DB::table('employees')
                ->select('emp_id', 'emp_name')
                ->where('faculty_id',$faculty_id)
                ->orderBy('emp_name', 'ASC')
                ->get();
        }*/

//         $employees = DB::select("
//     SELECT e.emp_id, e.emp_name, f.faculty, f.faculty_id
//     FROM employees e
//     JOIN (
//         SELECT faculty, faculty_id
//         FROM faculties
//         WHERE faculty_id IN (
//             SELECT faculty_id
//             FROM TABLE(populate_faculties('$emp_id'))
//         )
//     ) f ON e.faculty_id = f.faculty_id

//     ORDER BY e.emp_name ASC, f.faculty_id ASC
// ");



$emp_id = $request->session()->get('userinfo')->emp_id;
$otherDetails = DB::table('employees')->select('department_id')->where('emp_id', $emp_id)->first();


$facultyIds = DB::select("SELECT faculty_id FROM TABLE(populate_faculties('$emp_id'))");

$facultyIds = array_column($facultyIds, 'faculty_id');

$employees = DB::table('employees as e')
    ->select(
        'e.emp_id', 
        'e.emp_name', 
        'f.faculty', 
        'f.faculty_id', 
        'a.designation', 
        'd.department_name'
    )
    ->leftJoin('faculties as f', 'e.faculty_id', '=', 'f.faculty_id')
    ->whereIn('f.faculty_id', $facultyIds) // Ensure faculty filtering
    ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id')
    ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id')
    ->where('e.emp_status', 'Active')
    ->orderBy('f.faculty_id', 'ASC')
    ->get();



// dd($employees);



        return view("emp_indivisual_timing.emp_indivisual_timing_faculty_wise", compact('posts', 'employees'));
    }


    public function searchEmpTimingFacultyWise(Request $request)
    {
        $search = $request->input('searchemp');
        $faculty_id = $request->session()->get('userinfo')->faculty_id;
        $emp_id = $request->session()->get('userinfo')->emp_id;
        $employee = Employee::where('emp_id', $search)->with('department', 'designation', 'project', 'faculty')->first();

        // $employees = DB::table('employees')
        //     ->select('emp_id', 'emp_name')
        //     ->where('faculty_id',$faculty_id)
        //     ->orderBy('emp_name', 'ASC')
        //     ->get();

        $facultyIds = DB::select("SELECT faculty_id FROM TABLE(populate_faculties('$emp_id'))");

$facultyIds = array_column($facultyIds, 'faculty_id');

$employees = DB::table('employees as e')
    ->select(
        'e.emp_id', 
        'e.emp_name', 
        'f.faculty', 
        'f.faculty_id', 
        'a.designation', 
        'd.department_name'
    )
    ->leftJoin('faculties as f', 'e.faculty_id', '=', 'f.faculty_id')
    ->whereIn('f.faculty_id', $facultyIds) // Ensure faculty filtering
    ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id')
    ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id')
    ->where('e.emp_status', 'Active')
    ->orderBy('f.faculty_id', 'ASC')
    ->get();
            // dd($employees);

        if (isset($employee->father_name)) {
            if ($employee->gender == "Female" && $employee->marital_status == "Married") {
                $e_status = 'W/O';
            } elseif ($employee->gender == "Female") {
                $e_status = 'D/O';
            } else {
                $e_status = 'S/O';
            }
        } else {
            $e_status = '';
            $father_name = '';
        }

        Session::forget('employee_id');

        Session::put('employee_id', $search);



        $posts = EmployeesTiming::select('*')

            ->where('emp_id', $search)

            ->orderBy('sno', 'ASC')

            ->get();


        return view("emp_indivisual_timing.emp_indivisual_timing_faculty_wise", compact('posts', 'employee', 'e_status', 'employees'));
    }


    public function updateEmpTimingFacultyWise(Request $request, $id)
    {
        $faculty_id = $request->session()->get('userinfo')->faculty_id;
        $post['auth_emp_id'] = $request->session()->get('userinfo')->emp_id;
        $post['emp_id'] = $id;
        $post['created_at'] = date('Y-m-d H:i:s');


        $request->validate([

            'time_in.*' => 'required|string|date_format:H:i',

            'time_out.*' => 'required|string|date_format:H:i',

        ]);



        $day_names = $request->day_name;

        $time_inn = $request->time_in;

        $time_outt = $request->time_out;



        foreach ($day_names as $x => $day_name) {

            $day_id = $x + 1;

            $time_in = $time_inn[$x];

            $time_out = $time_outt[$x];



            DB::table('EMPLOYEES_TIMINGS')->updateOrInsert(

                ['EMP_ID' => $id, 'SNO' => $day_id],

                ['DAY_NAME' => $day_name, 'TIME_IN' => $time_in, 'TIME_OUT' => $time_out]

            );

        }


        DB::table('faculty_roster_log')->insert($post);

        return redirect()->back()->with('success', 'Employee Time In & Time Out Updated Successfully');
    }



}
