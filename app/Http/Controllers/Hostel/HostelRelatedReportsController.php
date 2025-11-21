<?php

namespace App\Http\Controllers\Hostel;

use App\Http\Controllers\Controller;
use App\Models\Transports\Faculty;
use App\Models\Transports\Transport;
//use http\Env\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HostelRelatedReportsController extends Controller
{
    public function index()
    {
        // $transports=Transport::all();
        $faculties = Faculty::all();
        $projects = DB::select("select * from projects");
        $hostels_types = DB::select("select * from hostel");
        $hostlings = [];

        return view('hostel.hostel_related.hostel_related', ['faculties' => $faculties, 'hostels_types' => $hostels_types, 'projects' => $projects, 'hostlings' => $hostlings]);
    }
    public function getHosteActiveStudents(Request $request)
    {
        // dd($request->all());
        $searchshosportname = $request->input('searchshosportname');
        $searchsfaculty = $request->input('searchstransportfaculty');
        $searchsbyprohect = $request->input('searchsprojectname');
        $searchfrom = $request->input('from_date');
        $searchto = $request->input('to_date');
        $faculties = Faculty::all();
        $projects = DB::select("select * from projects");
        $hostels_types = DB::select("select * from hostel");

        // ************************************************************************************************
        switch ($request->input('blnc_actv_std')) {
            case 'Hostel Balances Active Students':

                if ($searchsfaculty = null || $searchfrom = null || $searchsbyprohect == null  || $searchto == null) {
                    // if (preg_match("/^[0-9-]+$/", $searchsfaculty)) {
                    // echo "MATCH";  // prints MATCH
                    // return redirect()->back();
                    // }
                    // Save model
                    // print_r('testing');
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                and a.hostel_id ='" . $searchshosportname . "'
                and a.project_id = '" . $searchsbyprohect . "'
                and e.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                    }
                } elseif ($searchfrom && $searchto == null) {
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                and a.hostel_id ='" . $searchshosportname . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_id = '" . $searchsbyprohect . "'
                and e.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                    }
                } else {
                    // Save model
                    // print_r('testing');
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                and a.hostel_id ='" . $searchshosportname . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_id = '" . $searchsbyprohect . "'
                and e.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");
                    dd($hostlings);

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                    }
                }

                return view('hostel.hostel_related.hostel_active_students', [
                    'faculties' => $faculties,
                    'hostels_types' => $hostels_types,
                    'projects' => $projects,
                    'hostlings' => $hostlings,
                    'grand_totals' => $grand_totals,
                    'searchshosportname' => $searchshosportname,
                    'searchsbyprohect' => $searchsbyprohect,
                    'searchsfaculty' => $searchsfaculty,
                    'searchto' => $searchto,
                    'searchfrom' => $searchfrom
                ]);
                //                die;
                break;

            case 'Hostel Dr Balances Students':
                // Preview model
                // print_r('testing1');
                // dd($searchsfaculty,$searchfrom,$searchto);
                if ($searchsfaculty = null || $searchfrom = null || $searchsbyprohect == null || $searchshosportname == null || $searchto == null) {

                    // print_r('tets1');
                    // dd($transportings[0]->student_id);
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                    }
                } elseif ($searchfrom && $searchto == null) {
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                and a.hostel_id ='" . $searchshosportname . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_id = '" . $searchsbyprohect . "'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                        // print_r('tets157');
                    }
                } else {
                    $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                from students_enrollment_report a
--                inner join transport_station b on a.transport_station_id = b.transport_station_id
                inner join hostel d on a.hostel_id = d.hostel_id
                inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                and a.hostel_status = 'Active'
                and a.hostel_id ='" . $searchshosportname . "'
                and a.faculty_id='" . $searchsfaculty . "'
                and a.project_id = '" . $searchsbyprohect . "'
                and e.transaction_date between '" . $searchfrom . "' and '" . $searchto . "'
                group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");

                    $grand_totals = 0;
                    foreach ($hostlings as $total_dr) {
                        $total_value = $total_dr->total;
                        $grand_totals += $total_value;
                        // print_r('tets12');
                    }
                }

                return view('hostel.hostel_related.hostel_active_students', [
                    'faculties' => $faculties,
                    'hostels_types' => $hostels_types,
                    'projects' => $projects,
                    'hostlings' => $hostlings,
                    'grand_totals' => $grand_totals,
                    'searchshosportname' => $searchshosportname,
                    'searchsbyprohect' => $searchsbyprohect,
                    'searchsfaculty' => $searchsfaculty,
                    'searchto' => $searchto,
                    'searchfrom' => $searchfrom
                ]);
                //                die;
                break;

                // case 'Hostel Dr Balances With Pic':
                // // Redirect to advanced edit
                //// print_r('testing2');
                //// die;
                // $trasnportings=[];
                // $trasnportings=DB::select('select pic from students_pictures');
                //// dd($trasnportings);
                //// break;
                //// case 'Transport Balances Non Active Students':
                //// // Redirect to advanced edit
                //
                //
                ////        *********************************************************************************
                //
                // if($searchsfaculty = null || $searchfrom = null || $searchsbyprohect == null || $searchshosportname == null || $searchto == null) {
                //
                //// print_r('tets1');
                // $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                // from students_enrollment_report a
                //-- inner join transport_station b on a.transport_station_id = b.transport_station_id
                // inner join hostel d on a.hostel_id = d.hostel_id
                // inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                // inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                // and a.hostel_status = 'Active'
                // group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");
                //// dd($hostlings);
                // $grand_totals = 0;
                // foreach ($hostlings as $total_dr) {
                // $total_value = $total_dr->total;
                // $grand_totals += $total_value;
                //// dd($transportings[0]->student_id);
                // }
                // }
                // elseif($searchfrom && $searchto == null){
                //
                //// print_r('tets157');
                //// dd($transportings);
                // $hostlings=DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                // from students_enrollment_report a
                //-- inner join transport_station b on a.transport_station_id = b.transport_station_id
                // inner join hostel d on a.hostel_id = d.hostel_id
                // inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                // inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                // and a.hostel_status = 'Active'
                // and a.hostel_id ='".$searchshosportname."'
                // and a.faculty_id='".$searchsfaculty."'
                // and a.project_id = '".$searchsbyprohect."'
                // group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");
                //// dd($hostlings);
                // $grand_totals=0;
                // foreach ($hostlings as $total_dr) {
                // $total_value = $total_dr->total;
                // $grand_totals += $total_value;
                // }
                // }
                // else {
                // $hostlings = DB::select("select nvl(sum(e.dr),0)-nvl(sum(e.cr),0) as total,a.student_name,a.hostel_status,a.semester, a.student_id,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id
                // from students_enrollment_report a
                //-- inner join transport_station b on a.transport_station_id = b.transport_station_id
                // inner join hostel d on a.hostel_id = d.hostel_id
                // inner join student_hostel_fee_ledger e on a.student_id=e.student_id
                // inner join detail_chart_of_accounts c on c.detail_account_id=e.detail_account_id
                // and a.hostel_status = 'Active'
                // and a.hostel_id ='" . $searchshosportname . "'
                // and a.faculty_id='" . $searchsfaculty . "'
                // and a.project_id = '" . $searchsbyprohect . "'
                // and e.transaction_date between '".$searchfrom."' and '".$searchto."'
                // group by a.student_id, a.student_name,a.hostel_status,a.semester,a.faculty_short_name,a.student_cell_no,d.hostel_id,d.hostel_name,c.detail_account_id");
                //// dd($hostlings);
                // $grand_totals = 0;
                // foreach ($hostlings as $total_dr) {
                // $total_value = $total_dr->total;
                // $grand_totals += $total_value;
                //// print_r('tets12');
                //// dd($transportings);
                // }
                // }

                return view('hostel.hostel_related.hostel_active_students', [
                    'faculties' => $faculties,
                    'hostels_types' => $hostels_types,
                    'projects' => $projects,
                    'hostlings' => $hostlings,
                    'grand_totals' => $grand_totals,
                    'searchshosportname' => $searchshosportname,
                    'searchsbyprohect' => $searchsbyprohect,
                    'searchsfaculty' => $searchsfaculty,
                    'searchto' => $searchto,
                    'searchfrom' => $searchfrom
                ]);
                // die;
                break;
                // *****************************************************************************************
        }
        // *******************************************************************************************
    }

    // }
}
