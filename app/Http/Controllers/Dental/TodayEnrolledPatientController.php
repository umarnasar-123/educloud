<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Dental\HospitalPatient;
use Carbon\Carbon;

class TodayEnrolledPatientController extends Controller
{
    public function index()
    {
        //        $tesla = $data->treatment_id + 1;
        $todayDate = Carbon::now()->format('Y-m-d');
        $data = HospitalPatient::where('entry_date', $todayDate)->get();

        return view('dental.today_enrolled_patient.today_enrolled_patient')->with(['data' => $data]);
    }
}
