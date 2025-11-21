<?php

namespace App\Http\Controllers\SuperAdmin\Admission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdmissionDashboardController extends Controller
{
    public function admissionDashboard()
    {

        return view('super_admin.admission.admission_dashboard');
    }
}
