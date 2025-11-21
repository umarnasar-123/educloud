<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgFeeStructure;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStdSibling;
use App\Models\College\ClgStudent;
use App\Models\College\ClgStudentOutstanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ClgReportController extends Controller
{
    public function index()
    {
        $clg_fees = ClgFeeStructure::All();
        $program = ClgProgram::all();
        $query = [];
        $prgrm = '';
        $grnum = '';
        $cls = '';
        $date_start = '';
        $date_end = '';

        return view("college_dashboard.clg_report.clg_report_index", [
            'query' => $query, 'program' => $program,
            'prgrm' => $prgrm, 'gr' => $grnum, 'cls' => $cls, 'date_start' => $date_start, 'date_end' => $date_end
        ]);
    }

    public function searchreport(Request $request)
    {
        $start_date_final = date('Y-M-d', strtotime($request->start_date));
        $end_date_final = date('Y-M-d', strtotime($request->end_date));
        $program = ClgProgram::all();
        $grnum = $request->grno;
        $prgrm = $request->program;
        $date_start = $request->start_date;
        $date_end = $request->end_date;
        $cls = $request->class;
        //2022-SEP-01
        //        $class =1;
        if (
            $request->end_date == null && $request->start_date == null &&
            $request->class == '' && $request->program == ''
        ) {
            $query = DB::select("
        select clg_students.name,clg_students.class,clg_student_outstandings.std_id,
        sum(clg_student_outstandings.total_outstanding) as total_outstanding,
        sum(clg_student_outstandings.receive_outstanding) as receive_outstanding ,clg_student_outstandings.status
        from clg_student_outstandings inner join clg_students
        on clg_student_outstandings.std_id = clg_students.id
        where clg_students.gr_no = '" . $request->grno . "'
        group by clg_student_outstandings.std_id,clg_student_outstandings.status,clg_students.class,clg_students.name
        ");
        } else {
            $query = DB::select("

            SELECT clg_students.name, clg_students.class, clg_student_outstandings.std_id,
       SUM(clg_student_outstandings.total_outstanding) AS total_outstanding,
       SUM(clg_student_outstandings.receive_outstanding) AS receive_outstanding,
       SUM(clg_student_outstandings.total_outstanding) - SUM(clg_student_outstandings.receive_outstanding) AS difference,
       CASE
         WHEN SUM(clg_student_outstandings.total_outstanding) - SUM(clg_student_outstandings.receive_outstanding) > 0 THEN 'N'
         WHEN SUM(clg_student_outstandings.total_outstanding) - SUM(clg_student_outstandings.receive_outstanding) IS NULL THEN 'N'
         ELSE 'Y'
       END AS status
FROM clg_student_outstandings
INNER JOIN clg_students ON clg_student_outstandings.std_id = clg_students.id
WHERE clg_students.class =  '" . $request->class . "' AND clg_students.program_id ='" . $request->program . "'
GROUP BY clg_student_outstandings.std_id, clg_students.class, clg_students.name

      -- select clg_students.name,clg_students.class,clg_student_outstandings.std_id,
        --sum(clg_student_outstandings.total_outstanding) as total_outstanding,
        --sum(clg_student_outstandings.receive_outstanding) as receive_outstanding
       -- clg_student_outstandings.status
       -- from clg_student_outstandings inner join clg_students
       -- on clg_student_outstandings.std_id = clg_students.id
       -- where
        --clg_student_outstandings.rec_date BETWEEN '03-FEB-2022' AND '18-MAY-2023' and
        --clg_student_outstandings.std_id = '401'
        --clg_students.class =  '" . $request->class . "'
        --and clg_students.program_id = '" . $request->program . "'
        --group by clg_student_outstandings.std_id,clg_students.class,clg_students.name
     --   select clg_students.name,clg_students.class,clg_student_outstandings.std_id,
       -- sum(clg_student_outstandings.total_outstanding) as total_outstanding,
        --sum(clg_student_outstandings.receive_outstanding) as receive_outstanding
               --,clg_student_outstandings.status
        --from clg_student_outstandings inner join clg_students
        --on clg_student_outstandings.std_id = clg_students.id
        --where
            --clg_student_outstandings.rec_date BETWEEN '" . $start_date_final . "' AND '" . $end_date_final . "' and
        --clg_students.class = '" . $request->class . "'
        --and clg_students.program_id = '" . $request->program . "'
        --group by clg_student_outstandings.std_id,clg_student_outstandings.status,clg_students.class,clg_students.name
        ");
        }
        
        return view("college_dashboard.clg_report.clg_report_index", [
            'query' => $query, 'program' => $program,
            'prgrm' => $prgrm, 'gr' => $grnum, 'cls' => $cls, 'date_start' => $date_start, 'date_end' => $date_end
        ]);
    }
}
