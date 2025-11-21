<?php

namespace App\Http\Controllers\Academia\Admissions;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $today = Carbon::today();
        $sevenDaysAgo = Carbon::today()->subDays(7);
        $employeeId = Auth::user()->emp_id;


        $faculties = DB::table('faculties')
            ->whereIn('faculty_id', function ($query) use ($employeeId) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$employeeId'))"));
            })

            ->select('faculty_id')
            ->pluck('faculty_id');

        //Retrieve Today record
        $tot_app_today = DB::table('admission_inquiry')
            ->whereDate('INQUIRY_DATE', $today)
            ->whereIn('faculty_id', $faculties)
            ->count();
//        dd($today);

        // Retrieve the records from the last 7 days in the "admission_inquiry" table
        $lastSevenDaysRecords = DB::table('admission_inquiry')
            ->whereDate('INQUIRY_DATE', '>=', $sevenDaysAgo)
            ->whereIn('faculty_id', $faculties)
            ->count();

        $currentMonthRecords = DB::table('admission_inquiry')
            ->whereMonth('INQUIRY_DATE', $currentMonth)
            ->whereYear('INQUIRY_DATE', $currentYear)
            ->whereIn('faculty_id', $faculties)
            ->count();
        $currentYearRecords = DB::table('admission_inquiry')
            ->whereMonth('INQUIRY_DATE', $currentMonth)
            ->whereYear('INQUIRY_DATE', $currentYear)
            ->whereIn('faculty_id', $faculties)
            ->count();


        $offer_type_fetch = DB::table('ADMISSION_INQUIRY_OFFER_TYPE')->first('offer_type');
        $offer_type = $offer_type_fetch->offer_type;
        preg_match_all('!\d+!', $offer_type, $matches);

        $currentYear = (int)$matches[0][0];
        $nextYear = (int)$matches[0][0] + 1;

        $start_date = $currentYear . '-06-01';
        $end_date = $nextYear . '-05-31';

       // dd($start_date,$end_date);

        $currentYearRecords = DB::table('admission_inquiry')
            ->whereBetween('INQUIRY_DATE', [$start_date, $end_date])
//            ->whereYear('INQUIRY_DATE', $currentYear)
//            ->whereIn('faculty_id', $faculties)
            ->count();

//        dd($currentYearRecords);

        $start_date_l = ($currentYear-1) . '-06-01';
        $end_date_l = ($nextYear-1) . '-05-31';

        //Retrieve Today record
        $tot_add_today = DB::table('STUDENTS_ENROLLMENT_REPORT')
            ->whereDate('ADMISSION_DATE', $today)
            ->whereIn('faculty_id', $faculties)
            ->count();


        $currentDate = Carbon::today();

        // Retrieve the records from the last 7 days in the "admission_inquiry" table
        $startDates = $currentDate->copy()->subDays(7)->startOfDay();
        $endDates = $currentDate->copy()->subDays(1)->endOfDay();
// Query using Laravel Eloquent
        $tot_add_sevend = DB::table('STUDENTS_ENROLLMENT_REPORT')
            ->whereIn('faculty_id', $faculties)
            ->whereBetween('ADMISSION_DATE', [$startDates, $endDates])
            ->where('STATUS', '=', 'Active')
            ->count();

        // Retrieve the records from the current month in the "admission_inquiry" table
//        $tot_add_month = DB::table('STUDENTS_ENROLLMENT_REPORT')
//            ->whereBetween('ADMISSION_DATE', [$start_date, date('Y-m-d')])
//            ->whereIn('faculty_id', $faculties)
//            ->where('STATUS', '=', 'Active')
//            ->count();

        $tot_add_month = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.project',
                'a.faculty',
                'a.program',
                'a.admission_date',
                'a.class_offer_type',
                'a.status',
                DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
            )
//            ->where('a.class_offer_type', 'Fall2023')
            ->where('a.admission_date', '>=', $start_date) // First additional where clause
            ->where('a.admission_date', '<=', date('Y-m-d')) // Second additional where clause
            ->where('a.status', '=', 'Active') // Second additional where clause
            ->get();

//        dd($currentYear-1);
//        $tot_add_month_l_y = DB::table('STUDENTS_ENROLLMENT_REPORT')
//            ->whereIn('faculty_id', $faculties)
//            ->whereBetween('ADMISSION_DATE', [$start_date_l, ($currentYear-1).'-'.date('m-d')])
//            ->where('STATUS', '=', 'Active')
//            ->count();

        $tot_add_month_l_y = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.project',
                'a.faculty',
                'a.program',
                'a.admission_date',
                'a.class_offer_type',
                'a.status',
                DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
            )
//            ->where('a.class_offer_type', 'Fall2023')
            ->where('a.admission_date', '>=', $start_date_l) // First additional where clause
            ->where('a.admission_date', '<=',  ($currentYear-1).'-'.date('m-d')) // Second additional where clause
            ->where('a.status', '=', 'Active') // Second additional where clause
            ->count();

//        $tot_add_this_year = DB::table('STUDENTS_ENROLLMENT_REPORT')
//            ->whereIn('faculty_id', $faculties)
//            ->whereBetween('ADMISSION_DATE', [$start_date, $end_date])
//            ->where('STATUS', '=', 'Active')
//            ->count();
//        dd($start_date_l, $end_date_l);
        $tot_add_this_year = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.project',
                'a.faculty',
                'a.program',
                'a.admission_date',
                'a.class_offer_type',
                'a.status',
                DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
            )
//            ->where('a.class_offer_type', 'Fall2023')
            ->where('a.admission_date', '>=', $start_date) // First additional where clause
            ->where('a.admission_date', '<=', $end_date) // Second additional where clause
            ->where('a.status', '=', 'Active') // Second additional where clause
            ->get();

//        dd($start_date_l);
//        $tot_add_last_year = DB::table('STUDENTS_ENROLLMENT_REPORT')
//            ->whereIn('faculty_id', $faculties)
//            ->whereBetween('ADMISSION_DATE', [$start_date_l, $end_date_l])
//            ->where('STATUS', '=', 'Active')
//            ->count();

        $tot_add_last_year = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.project',
                'a.faculty',
                'a.program',
                'a.admission_date',
                'a.class_offer_type',
                'a.status',
                DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
            )
//            ->where('a.class_offer_type', 'Fall2023')
            ->where('a.admission_date', '>=', $start_date_l) // First additional where clause
            ->where('a.admission_date', '<=', $end_date_l) // Second additional where clause
            ->where('a.status', '=', 'Active') // Second additional where clause
            ->count();

        $assigned_faculties = DB::select("select faculty_id, faculty_short_name
                                    from faculties
                                    order by faculty_id");
        $projects = DB::table('projects')->select('project_id', 'project_short_name')->get();
        //dd($projects);
        $fac_add = array();
        $project_add = array();

        foreach ($assigned_faculties as $key=>$faculties) {
            if ($faculties->faculty_id == 8) {
                break;
            }
            $modifiedString = str_replace('-', '', $offer_type);
            //dd($modifiedString);
//              $tot =  DB::table('STUDENTS_ENROLLMENT_REPORT')
//               ->whereBetween('ADMISSION_DATE', [$start_date, $end_date])
//               ->where('FACULTY_ID','=', $faculties->faculty_id)
//               ->where('class_offer_type','=', $modifiedString)
//                ->count();
            $tot = DB::table('students_enrollment_report as a')
                ->select(
                    'a.student_id',
                    'a.student_name',
                    'a.faculty_id',
                    'a.father_name',
                    'a.project',
                    'a.faculty',
                    'a.program',
                    'a.admission_date',
                    'a.class_offer_type',
                    'a.status',
                    DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                    DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
                )
//            ->where('a.class_offer_type', 'Fall2023')
                ->where('a.admission_date', '>=', $start_date) // First additional where clause
                ->where('a.admission_date', '<=', $end_date) // Second additional where clause
                ->where('a.faculty_id','=', $faculties->faculty_id)
                ->where('a.status', '=', 'Active') // Second additional where clause
                ->get();
//            dd($tot);

            $fac_add[$key][0] = $faculties->faculty_short_name;
            $fac_add[$key][1] = $faculties->faculty_id;
            $fac_add[$key][2] = $tot;
        }

        foreach ($projects as  $key=>$project) {
            $tot = DB::table('students_enrollment_report as a')
                ->select(
                    'a.student_id',
                    'a.student_name',
                    'a.project_id',
                    'a.father_name',
                    'a.project',
                    'a.faculty',
                    'a.program',
                    'a.admission_date',
                    'a.class_offer_type',
                    'a.status',
                    DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                    DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
                )
//            ->where('a.class_offer_type', 'Fall2023')
                ->where('a.admission_date', '>=', $start_date) // First additional where clause
                ->where('a.admission_date', '<=', $end_date) // Second additional where clause
                ->where('a.project_id','=', $project->project_id)
                ->where('a.status', '=', 'Active') // Second additional where clause
                ->get();

            $project_add[$key][0] = $project->project_short_name;
            $project_add[$key][1] = $project->project_id;
            $project_add[$key][2] = $tot;
        }

//        dd($project_add);

        $data = [
            'tot_app_today' => $tot_app_today,
            'currentYearRecords' => $currentYearRecords,
            'lastSevenDaysRecords' => $lastSevenDaysRecords,
            'currentMonthRecords'=> $currentMonthRecords,
            'tot_add_today' => $tot_add_today,
            'tot_add_month_l_y' => $tot_add_month_l_y,
            'tot_add_sevend' => $tot_add_sevend,
            'tot_add_month' => $tot_add_month,
            'tot_add_this_year' => $tot_add_this_year,
            'tot_add_last_year' => $tot_add_last_year,
            'fac_add' => $fac_add,
            'project_add' => $project_add,
        ];
        return view('academia.admissions.dashboard', $data);
    }
    public function totAddThisYear() {
        $currentYear = Carbon::now()->year;
        $start_date = $currentYear . '-06-01';
//        $end_date = $nextYear . '-05-31';
//
//        $start_date_l = ($currentYear-1) . '-06-01';
//        $end_date_l = ($nextYear-1) . '-05-31';
//        $currentMonth = Carbon::now()->month;
//        $currentYear = Carbon::now()->year;
//        $today = Carbon::today();
//        $sevenDaysAgo = Carbon::today()->subDays(7);
//        $employeeId = Auth::user()->emp_id;
        $tot_add_month = DB::table('students_enrollment_report as a')
            ->select(
                'a.student_id',
                'a.student_name',
                'a.father_name',
                'a.project',
                'a.faculty',
                'a.program',
                'a.admission_date',
                'a.class_offer_type',
                'a.status',
                DB::raw('(SELECT SUM(dr) FROM student_ledger WHERE student_id = a.student_id) as dr'),
                DB::raw('(SELECT SUM(cr) FROM student_ledger WHERE student_id = a.student_id) as cr')
            )
//            ->where('a.class_offer_type', 'Fall2023')
            ->where('a.admission_date', '>=', $start_date) // First additional where clause
            ->where('a.admission_date', '<=', date('Y-m-d')) // Second additional where clause
            ->where('a.status', '=', 'Active') // Second additional where clause
            ->get();
        $tot_add_month_cr=array();
        foreach ($tot_add_month as $item) {
            // $sum1 +=$item->cr;
            if ($item->cr != null || $item->cr != '')
                array_push($tot_add_month_cr, $item->cr);
        }

        return response()->json(['tot_add_month' => count($tot_add_month), 'total_add_month_cr' =>count($tot_add_month_cr)]);
    }
    public function faculty_wise_admissions(Request $request) {
        $offer_type_fetch = DB::table('ADMISSION_INQUIRY_OFFER_TYPE')->first('offer_type');
        $offer_type = $offer_type_fetch->offer_type;
//        dd($offer_type);
        preg_match_all('!\d+!', $offer_type, $matches);
        $currentYear = (int)$matches[0][0];
        $start_date = $currentYear . '-06-01';
        $currentMonth = Carbon::now()->month;
//        $tot =  DB::table('STUDENTS_ENROLLMENT_REPORT')
//                ->whereMonth('ADMISSION_DATE', $currentMonth)
//                ->whereYear('ADMISSION_DATE', $currentYear)
////            ->whereBetween('ADMISSION_DATE', [$start_date, date('Y-m-d')])
//
//            ->where('faculty_id', $request->faculty_id)
//            ->get();
//        $tot = DB::table('STUDENTS_ENROLLMENT_REPORT')
//            ->whereMonth('ADMISSION_DATE', $currentMonth)
//            ->whereYear('ADMISSION_DATE', $currentYear)
//            ->where('faculty_id', $request->faculty_id)
//            ->select('department_id', DB::raw('COUNT(*) as count'))
//            ->groupBy('department_id')
//            ->get();
        $tot = DB::table('STUDENTS_ENROLLMENT_REPORT')
            ->join('departments', 'STUDENTS_ENROLLMENT_REPORT.department_id', '=', 'departments.department_id')
//            ->whereMonth('STUDENTS_ENROLLMENT_REPORT.ADMISSION_DATE', $currentMonth)
//            ->whereYear('STUDENTS_ENROLLMENT_REPORT.ADMISSION_DATE', $currentYear)
            ->whereBetween('ADMISSION_DATE', [$start_date, date('Y-m-d')])
            ->where('STUDENTS_ENROLLMENT_REPORT.faculty_id', $request->faculty_id)
            ->select('STUDENTS_ENROLLMENT_REPORT.department_id', 'departments.department_name', DB::raw('COUNT(*) as count'))
            ->groupBy('STUDENTS_ENROLLMENT_REPORT.department_id', 'departments.department_name')
            ->get();
//        dd($tot);

        return view('academia.admissions.admitted-dept-list', ['data' => $tot]);

    }

}
