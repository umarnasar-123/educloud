<?php

namespace App\Http\Controllers\Transport;

use App\Models\Transports\Faculty;
use App\Http\Controllers\Controller;
use App\Models\Transports\Transport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransportRelatedController extends Controller
{
    //
    public function index()
    {
        $transports = Transport::all();
        $faculties = Faculty::all();
        //        dd($faculty);
        $transportings = [];
        return view('transport_work.transport_related_report.transport_related_report', ['transports' => $transports, 'faculties' => $faculties, 'transportings' => $transportings]);
    }
    public function getActiveStudent(Request $request)
    {
        //        dd($request->input('blnc_actv_std'));
        $searchstransports = $request->input('searchstransportname');
        $searchsfaculty = $request->input('searchstransportfaculty');
        $searchsbyprohect = $request->input('prpject_short_name');
        $searchfrom = $request->input('from_date');
        $searchto = $request->input('to_date');
        $transports = Transport::all();
        $faculties = Faculty::all();
        //        dd($searchfrom);
        switch ($request->input('blnc_actv_std')) {
            case 'Transport Balances Active Students':
                // Save model
                //                dd();
                //                print_r('testing');
                //                $transportings=DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester,e.transaction_id, a.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(e.amount) as total from students_enrollment_report a
                //                inner join transport_station b on a.transport_station_id = b.transport_station_id
                //                inner join transports d on a.transport_id = d.transport_id
                //                inner join student_transport_fee e on a.student_id = e.student_id
                //                and a.transport_status = 'Active'
                //                and a.transport_id = '".$searchstransports."'
                //                and a.faculty_id='".$searchsfaculty."'
                //                and a.project_short_name = '".$searchsbyprohect."'
                //                and e.transaction_id is null
                //                and e.for_month between '".$searchfrom."' and '".$searchto."'
                //                group by a.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,e.transaction_id,d.transport_id ");
                //                dd($transportings);
                if ($searchsfaculty = null || $searchfrom = null  || $searchto == null) {
                    //                    if (preg_match("/^[0-9-]+$/", $searchsfaculty)) {
                    //                        echo "MATCH";  // prints MATCH
                    //                        return redirect()->back();
                    //                    }
                    // Save model
                    //                dd();
                    //                print_r('testing');
                    $transportings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,b.transport_station,a.student_name,a.transport_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,c.detail_account_id
                from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.transport_status = 'Active'
                and a.transport_id =$searchstransports
                and a.project_short_name = 'MC'
                group by a.student_id,b.transport_station, a.student_name,a.transport_status,a.semester,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,c.detail_account_id
 ");
                    //                print_r('test1');
                    //                    dd($transportings);
                } elseif ($searchfrom && $searchto == null) {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester,e.transaction_id, a.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(e.amount) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_fee e on a.student_id = e.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                and e.transaction_id is not null
                group by a.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,e.transaction_id,d.transport_id ");
                    print_r('test12');
                    dd($transportings);
                } else {
                    // Save model
                    //                dd();
                    //                print_r('testing');
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester,e.transaction_id, a.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(e.amount) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_fee e on a.student_id = e.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                and e.transaction_id is not null
                and e.for_month between '" . $searchfrom . "' and '" . $searchto . "'
                group by a.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,e.transaction_id,d.transport_id ");
                    //                dd($transportings);
                }
                $grand_totals = 0;
                foreach ($transportings as $total_dr) {
                    $total_value = $total_dr->total;
                    $grand_totals += $total_value;
                }
                return view('transport_work.transport_related_report.transport_active_student', ['faculties' => $faculties, 'transports' => $transports, 'searchstransports' => $searchstransports, 'searchsfaculty' => $searchsfaculty, 'searchsbyprohect' => $searchsbyprohect, 'transportings' => $transportings, 'grand_totals' => $grand_totals]);
                //                die;
                break;

            case 'Transport Dr Balances Students':
                // Preview model
                //                print_r('testing1');
                //                dd($searchsfaculty,$searchfrom,$searchto);
                if ($searchsfaculty = null || $searchfrom = null  || $searchto == null) {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets1');
                    //                    dd($transportings[0]->student_id);
                } elseif ($searchfrom && $searchto == null) {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets157');
                    //                    dd($transportings);
                } else {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                and c.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets12');
                    //                    dd($transportings);
                }

                $grand_totals = 0;
                foreach ($transportings as $total_dr) {
                    $total_value = $total_dr->total;
                    $grand_totals += $total_value;
                }
                return view('transport_work.transport_related_report.transport_active_student_dr_blnc', ['faculties' => $faculties, 'transports' => $transports, 'searchstransports' => $searchstransports, 'searchsfaculty' => $searchsfaculty, 'searchsbyprohect' => $searchsbyprohect, 'transportings' => $transportings, 'grand_totals' => $grand_totals]);
                //                die;
                break;

            case 'Transport Dr Balances With Pic':
                // Redirect to advanced edit
                //                print_r('testing2');
                //                die;
                $trasnportings = [];
                $trasnportings = DB::select('select pic from students_pictures');
                //                dd($trasnportings);
                //                break;
                //            case 'Transport Balances Non Active Students':
                //                // Redirect to advanced edit

                //        *********************************************************************************

                if ($searchsfaculty = null || $searchfrom = null  || $searchto == null) {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets1');
                    //                    dd($transportings[0]->student_id);
                } elseif ($searchfrom && $searchto == null) {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets157');
                    //                    dd($transportings);
                } else {
                    $transportings = DB::select("select b.transport_station, a.student_name,a.transport_status,a.semester, c.student_id,a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id,sum(c.dr) as total from students_enrollment_report a
                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join transports d on a.transport_id = d.transport_id
                inner join student_transport_ledger c on a.student_id = c.student_id
                and a.transport_status = 'Active'
                and a.transport_id = '" . $searchstransports . "'
                and a.project_short_name = '" . $searchsbyprohect . "'
                and c.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by c.student_id,b.transport_station, a.student_name,a.transport_status,a.semester, a.faculty_short_name,a.student_cell_no,d.transport_name,d.transport_id  ");
                    //                    print_r('tets12');
                    //                    dd($transportings);
                }

                $grand_totals = 0;
                foreach ($transportings as $total_dr) {
                    $total_value = $total_dr->total;
                    $grand_totals += $total_value;
                }
                return view('transport_work.transport_related_report.transport_student_pic', ['faculties' => $faculties, 'transports' => $transports, 'searchstransports' => $searchstransports, 'searchsfaculty' => $searchsfaculty, 'searchsbyprohect' => $searchsbyprohect, 'transportings' => $transportings, 'grand_totals' => $grand_totals]);
                //                die;
                break;
                //        *****************************************************************************************
        }
        //        dd($request->transaction_id);
        // Get the search value from the request
        //        $testingi=[];
        //        foreach($trasnportings as $testing){
        ////            dd($testing->pic);
        //            $testingi=$testing;
        //        }
        //return view('transport_work.transport_related_report.transport_student_pic',['trasnportings'=>$trasnportings]);

        //dd($transportings);

        //        dd($ledgers);
        $transportings = [];
        $faculties = Faculty::all();
        $transports = Transport::all();
        return view('transport_work.transport_related_report.transport_related_report', ['faculties' => $faculties, 'transports' => $transports, 'searchstransports' => $searchstransports, 'searchsfaculty' => $searchsfaculty, 'searchsbyprohect' => $searchsbyprohect, 'transportings' => $transportings]);
    }
    //    public function index(){
    //        $transport=[];
    //        return view('transport_work.transport_student_search.search_student',['transport'=>$transport]);
    //    }
    //}

}
