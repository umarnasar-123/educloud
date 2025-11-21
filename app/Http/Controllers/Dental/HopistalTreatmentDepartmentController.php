<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class HopistalTreatmentDepartmentController extends Controller
{
    public function index()
    {
        $department_ids = '';
        $assigned_treatments = [];
        $departments = DB::select("select department_name,department_id from departments where faculty_id=5 and institute_id=15 order by department_id");
        $ot_assigned_treatments = DB::select("select treatment_name,treatment_id from hospital_treatments_list order by treatment_name ");
        return view('dental.hospital_treatment_depatmrent.hospital_treatment_depatmrent', ['department_ids' => $department_ids, 'departments' => $departments, 'assigned_treatments' => $assigned_treatments, 'ot_assigned_treatments' => $ot_assigned_treatments]);
    }

    public function getAssignedTreatment(Request $request)
    {
        $department_ids = $request->input('department_id');
        $departments = DB::select("select department_name,department_id
from departments
where faculty_id=5 and institute_id=15
order by department_id");
        //        $assigned_treatments = DB::table('HOSPITAL_TREATMENTS_IN_DEPT as a')
        //            ->select(
        //                DB::raw('(SELECT treatment_name FROM hospital_treatments_list WHERE treatment_id = a.treatment_id) AS Treatment'),
        //                'TREATMENT_ID',
        //                DB::raw('(SELECT regular_rate FROM hospital_treatments_list WHERE treatment_id = a.treatment_id) AS regular_rate'),
        //                DB::raw('(SELECT fast_track_rate FROM hospital_treatments_list WHERE treatment_id = a.treatment_id) AS fast_track_rate'),
        //                DB::raw('(SELECT executive_rate FROM hospital_treatments_list WHERE treatment_id = a.treatment_id) AS executive_rate')
        //            )
        //            ->where('department_id', '=', $department_ids)
        //            ->orderBy('treatment')
        //            ->get();
        $assigned_treatments = DB::select("select
(select treatment_name from hospital_treatments_list where treatment_id=a.treatment_id) Treatment,
TREATMENT_ID,
(select regular_rate from hospital_treatments_list where treatment_id=a.treatment_id) regular_rate,
(select fast_track_rate from hospital_treatments_list where treatment_id=a.treatment_id) fast_track_rate,
(select executive_rate from hospital_treatments_list where treatment_id=a.treatment_id) executive_rate
from HOSPITAL_TREATMENTS_IN_DEPT a
where department_id='" . $department_ids . "'
order by treatment");
        //        $ot_assigned_treatments = DB::select("select treatment_name,treatment_id from hospital_treatments_list
        //order by treatment_name");
        $ot_assigned_treatments = DB::table('hospital_treatments_list')
            ->select('treatment_name', 'treatment_id')
            ->orderBy('treatment_name')
            ->get();

        return view('dental.hospital_treatment_depatmrent.hospital_treatment_depatmrent', ['assigned_treatments' => $assigned_treatments, 'departments' => $departments, 'ot_assigned_treatments' => $ot_assigned_treatments, 'department_ids' => $department_ids]);
    }

    public function assignedNewTreatment($id, $id2)
    {
        $query = DB::insert("insert into hospital_treatments_in_dept(department_id,treatment_id)
    values ('" . $id2 . "','" . $id . "')");
        return redirect()->back()->with('success', 'Treatment Added Successfully');
    }

    public function deleteAssignedTreatment($id, $id2)
    {
        $delete = DB::delete("delete from hospital_treatments_in_dept where treatment_id='" . $id . "' and department_id='211'");
        return redirect()->back()->with('success', 'Treatment deleted Successfully');
    }
}
