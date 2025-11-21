<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Dental\Department;
use App\Models\Dental\HospitalPatient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CollectionReportController extends Controller
{
    public function index()
    {

        $collection = [];
        $collection_details = [];
        $other_expenses = [];
        $vall = 0;
        $vall6 = 0;
        $vall4 = 0;
        $data = HospitalPatient::skip(10)->take(10)->get();

        return view('dental.collection_report.collection_report')->with(['data' => $data, 'collection' => $collection, 'collection_details' => $collection_details, 'other_expenses' => $other_expenses, 'vall' => $vall, 'vall4' => $vall4, 'vall6' => $vall6]);
    }

    public function getDate(Request $request)
    {
        //dd($request);
        // Get the search value from the request
        $searchfromdate = $request->input('searchfromdates');
        $searchtodate = $request->input('searchtodates');
        $fdate = date('Y-m-d 00:00:00', strtotime($searchfromdate));  // Start of the day
        $tdate = date('Y-m-d 23:59:59', strtotime($searchtodate)); 

        //dd($fdate,$tdate);
        $userprofile = $request->session()->get('userinfo');
//        $collection = DB::table('HOSPITAL_PATIENT_TREATMENTS')->select(DB::raw('rate_type,
//                             sum(qty) as Qty,
//                             sum(qty*AMOUNT) As Total_Amount,
//                             sum(discount) as DISCOUNT,
//                             nvl(sum(QTY*AMOUNT),0)-nvl(sum(DISCOUNT),0) AS Net,
//                             sum(PAID) Paid,
//                             (nvl(sum(QTY*AMOUNT),0)-nvl(sum(DISCOUNT),0))-nvl(sum(PAID),0) AS Balance'))
//            ->whereDate('transaction_date', '=', DB::raw("TRUNC(to_date('" . $fdate . "','dd-mm-yy'))"))
//            ->where('status', '!=', 'unpaid')
//            ->groupBy('rate_type')
//            ->get();

        $collection = DB::table('HOSPITAL_PATIENT_TREATMENTS')
            ->join('EMPLOYEES', 'HOSPITAL_PATIENT_TREATMENTS.doctor_id', '=', 'EMPLOYEES.emp_id')
            ->select(DB::raw('rate_type,transaction_date,
                     sum(qty) as Qty,
                     sum(qty*AMOUNT) As Total_Amount,
                     sum(discount) as DISCOUNT,
                     nvl(sum(QTY*AMOUNT),0)-nvl(sum(DISCOUNT),0) AS Net,
                     sum(PAID) Paid,
                     (nvl(sum(QTY*AMOUNT),0)-nvl(sum(DISCOUNT),0))-nvl(sum(PAID),0) AS Balance,
                     EMPLOYEES.emp_name'))
//            ->whereDate('transaction_date', '>=', $fdate)
            ->whereBetween('transaction_date', array($fdate,$tdate) )
            ->where('status', '!=', 'unpaid')
            ->groupBy('rate_type', 'EMPLOYEES.emp_name','transaction_date')
            ->get();
        //dd($collection);

        //        DB::enableQueryLog();
       $collection_details = DB::table('HOSPITAL_PATIENT_TREATMENTS as a')
    ->select(
        'a.patient_id',
        'a.transaction_id',
        'a.transaction_date',
        'a.treatment_id',
        'a.qty',
        DB::raw("(SELECT COALESCE(emp_name, 'N/A') FROM employees WHERE emp_id = a.doctor_id ) AS doctor_name"),
        DB::raw("(SELECT COALESCE(treatment_name, 'N/A') FROM hospital_treatments_list WHERE treatment_id = a.treatment_id) AS Treatment"),
        DB::raw("(SELECT COALESCE(emp_name, 'N/A') FROM employees WHERE emp_id = a.entry_user) AS entry_by"),
        DB::raw("(SELECT COALESCE(emp_name, 'N/A') FROM employees WHERE emp_id = p.entry_user AND a.treatment_id = 1) AS entry_by_registeration"),
        DB::raw("(a.qty * a.amount) as Total_amount"),
        'a.DISCOUNT',
        DB::raw("(nvl((a.qty * a.amount), 0) - nvl(a.DISCOUNT, 0)) AS Net"),
        'a.PAID',
        DB::raw("(nvl((a.qty * a.amount), 0) - nvl(a.DISCOUNT, 0)) - nvl(a.paid, 0) AS Balance"),
        'a.STATUS',
        'a.NARRATION',
        'a.STATUS_CHANGE_BY',
        'a.patient_id',
        'a.entry_user',
        'a.treatment_id'
    )
    ->leftJoin('hospital_patients as p', 'a.patient_id', '=', 'p.patient_id')
    //->whereDate('a.transaction_date', '>=', $fdate)
    ->whereBetween('transaction_date', [$fdate, $tdate])
    ->where('a.status', '!=', 'unpaid')
    ->orderBy('a.transaction_date', 'asc')
    ->orderBy('a.transaction_id', 'desc')
    ->get();


        //            DB::table('HOSPITAL_PATIENT_TREATMENTS as a')->select('patient_id', 'transaction_id', 'transaction_date', 'treatment_id', 'qty',
        //            DB::raw("(select treatment_name from hospital_treatments_list where treatment_id=a.treatment_id) as Treatment"),
        //            DB::raw("(select emp_name from employees where emp_id= a.entry_user) as entry_by"),
        //            DB::raw("(qty*amount) as Total_amount"), 'DISCOUNT',
        //            DB::raw("nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0) AS Net"), 'PAID',
        //            DB::raw("(nvl((QTY*AMOUNT),0)-NVL(DISCOUNT,0))-nvl(paid,0) as Balance"), 'STATUS', 'NARRATION', 'STATUS_CHANGE_BY', 'patient_id', 'entry_user', 'treatment_id')
        //            ->whereDate('transaction_date', '=', Carbon::parse($fdate))
        //            ->where('status', '!=', 'unpaid')
        //            ->orderBy('transaction_Date', 'desc')
        //            ->orderBy('transaction_id', 'desc')
        //            ->get();
        //        dd(DB::getQueryLog());
        $other_expenses = DB::select("select expense_amount,expense_name, expense_description,ttransaction_status,transaction_date
from hospital_other_expenses
where transaction_date between '" . $fdate . "' and '" . $tdate . "'");
        $vall = 0;
        foreach ($collection as $collections) {
            $tests = $collections->paid;
            $vall += $tests;
        }
        $vall4 = 0;
        foreach ($collection_details as $collections) {
            $tests = $collections->paid;
            $vall4 += $tests;
        }
        $vall6 = 0;
        foreach ($other_expenses as $collections) {
            $tests = $collections->paid;
            $vall6 += $tests;
        }
        return view('dental.collection_report.collection_report', [ 'collection' => $collection, 'collection_details' => $collection_details, 'other_expenses' => $other_expenses, 'vall' => $vall, 'vall4' => $vall4, 'vall6' => $vall6]);
    }
}
