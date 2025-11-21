<?php

namespace App\Http\Controllers\Dental;


use App\Http\Controllers\Controller;
use App\Models\College\ClgProgram;
use App\Models\ComplaintType;
use App\Models\Dental\HospitalPatient;
use App\Models\Dental\HospitalTreatmentsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DentalHopistalTreatmentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), []);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $dental_hospital_treatment = HospitalTreatmentsList::create([
                'treatment_id' => $request->treatment_id,
                'treatment_name' => $request->treatment_name,
                'fast_track_rate_rate' => $request->fast_track_rate_rate,
                'executive_rate' => $request->executive_rate,
                'regular_rate' => $request->regular_rate,
            ]);
            return redirect()->back()->with('success', 'Hospital Treatment List Created Successfully');
        }
    }

    public function create()
    {
        $data = HospitalTreatmentsList::latest('treatment_id')->first();
        $tesla = $data->treatment_id + 1;
        return view('dental.hospital_treatment.create_hospital_treatment')->with(['tesla' => $tesla]);
    }

    public function index()
    {
        $data = HospitalTreatmentsList::all();
        return view('dental.hospital_treatment.list_hospital_treatment')->with(['data' => $data]);
    }

    public function edit($id)
    {
        $data = HospitalTreatmentsList::find($id);
        return view('dental.hospital_treatment.update_hospital_treatment')->with(['data' => $data]);
    }

    public function update(Request $request)
    {
        $patient = HospitalTreatmentsList::find($request->treatment_id);
        $patient->treatment_id = $request->treatment_id;
        $patient->treatment_name = $request->treatment_name;
        $patient->fast_track_rate = $request->fast_track_rate;
        $patient->executive_rate = $request->executive_rate;
        $patient->regular_rate = $request->regular_rate;
        $patient->update();
        return redirect()->back()->with('success', 'Hospital Treatment Updated Successfully');
    }
}
