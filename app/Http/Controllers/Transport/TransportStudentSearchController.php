<?php

namespace App\Http\Controllers\Transport;

use Auth;
use App\Http\Controllers\Controller;
use App\Models\Dental\HospitalTreatmentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransportStudentSearchController extends Controller
{
    //
    public function getStudentSearch(Request $request)
    {
        //        dd($request->transaction_id);
        // Get the search value from the request
        $searchstudent = $request->input('searchstudents');
        //        dd($searchstudent);
        //        $valditionn=^/(^[0-9]+[-]*[0-9]+$)/;
        $data = "";
        $student_id = $searchstudent;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $transport = DB::select("select * from students_enrollment_report
        where student_id='" . $searchstudent . "'");

        //        dd($ledgers);
        return view('transport_work.transport_student_search.search_student', [
            'transport' => $transport, 'searchstudent' => $searchstudent, 'data' => $data, 'student_id' => $student_id
        ]);
    }
    public function index()
    {
        $transport = [];
        $data = [];
        return view('transport_work.transport_student_search.search_student', [
            'transport' => $transport, 'data' => $data
        ]);
    }
}
