<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Dental\Department;
use App\Models\Dental\HospitalPatient;
use App\Models\Dental\HospitalTreatmentsList;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class HopistalPatientController extends Controller
{
    public function store(Request $request)
    {
        //dd($request);
        $data = HospitalPatient::latest('patient_id')->first();
        $tesla = substr($data->patient_id, 0, 5) + 1;
        $tesla1 = $tesla . '23';
        $dr_id = $request->doctor_id;
        // Patient Treatment ID


        $vYear = Carbon::now()->format('y');
        $vRoll = HospitalPatient::whereRaw("SUBSTR(patient_id, -2) = :p0", [$vYear])
                ->max(\DB::raw('TO_NUMBER(SUBSTR(patient_id, 1, LENGTH(patient_id)-2))')) ?? 0;
        $p7110PatientId = $vRoll + 1 . $vYear;

        // Patient Treatment ID


        $userprofile = $request->session()->get('userinfo');
        $todayDate = Carbon::now()->format('Y-m-d');
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $dob = Carbon::parse($request->dob)->format('Y-m-d');
            $dental_hospital_patient = HospitalPatient::create(
                [
                    'patient_id' => (int)$p7110PatientId,
                    'old_no' => (int)$request->old_no == null ? null : (int)$request->old_no,
                    'name' => $request->name,
                    'fname' => $request->fname,
                    'gender' => $request->gender,
                    'nic_no' => $request->nic_no,
                    'dob' => null,
                    'cell_no' => $request->cell_no,
                    'phone_no' => $request->phone_no,
                    'email' => $request->email,
                    'address' => $request->address,
                    'blood_group' => $request->blood_group,
                    'entry_date' => $todayDate,
                    'entry_user' => (int)$userprofile->emp_id,
                    'remarks' => $request->remarks,
                    'diagnosis' => $request->diagnosis,
                    'department_id' => $request->dept_id,
                    'doctor_id' => $dr_id,
                    'shift' => $request->shift,
                    'time' => $request->time,
                    'rate_type' => $request->rate_type
                ]
            );


            return redirect()->back()->with('success', 'Patient Profile Created Successfully');
        }
    }

    public function checkUniNIC(Request $request)
    {

        $input = $request->all();
        //dd($input['nic']);

        $data = DB::select("select nic_no from hospital_patients where nic_no = '" . $input['nic'] . "'");

        //                $output = [
            //                'response' => [
                //                'code' => 200,
                //                'data' => $search_data
                //            ]
                //        ];
                //
                //        return response()->json($output);

                if(!empty($data)){

                    $output='exist';
                }else{
                    $output='not';
                }
                // dd($output);
        return response()->json($output);
//
//            $code   = 200;
//            $output = [
//                'response' =>
//                [
//                    'code'     => $code,
//                    'messages' => 'already',
//                    'data'     => $data,
//                ],
//            ];
//
//            return response()->json($output);



}



    public function create()
    {

        $data = HospitalPatient::latest('patient_id')->first();
        $tesla = $data->patient_id + 1;
        $doctors = Employee::all();
//        $departments = DB::select("select department_name,department_id
//        from departments where faculty_id=5 and institute_id=15
//        order by department_id");

        $all_active_emp = DB::select("select emp_name,emp_id from employees where emp_status='Active'
        order by emp_name");
       // dd($all_active_emp);

        $date = date('Y-m-d');
        //        Important Query Start
        //        $data = HospitalPatient::select('hospital_patient_treatments.*')
        //        ->join('hospital_patient_treatments', 'hospital_patient_treatments.patient_id', '=', 'hospital_patients.patient_id')
        //        ->where('hospital_patients.entry_date',$date)->where('hospital_patient_treatments.narration','Registration Charges')->get();
        //        Important Query End
        $data = HospitalPatient::select(DB::raw('hospital_patients.name as name, hospital_patient_treatments.*'))
            ->join('hospital_patient_treatments', 'hospital_patient_treatments.patient_id', '=', 'hospital_patients.patient_id')
            ->where('hospital_patients.entry_date', $date)
            ->where('hospital_patient_treatments.narration', 'Registration Charges')
            ->get();
//        dd($data);
        return view('dental.hospital_patient.create_patient_profile')->with([
            'tesla' => $tesla, 'all_active_emp' => $all_active_emp,
            'doctors' => $doctors, 'data' => $data
        ]);
    }

    public function edit($id)
    {
        $data = HospitalPatient::find($id);
        return view('dental.hospital_patient.edit_patient_profile')->with(['data' => $data]);
    }

    public function index()
    {
        $date = date('Y-m-d');
        $data = HospitalPatient::where('entry_date', $date)->get();
        return view('dental.hospital_patient.list_patient_profile')->with(['data' => $data]);
    }

    public function update(Request $request)
    {
        $patient = HospitalPatient::find($request->patient_id);
        $patient->patient_id = $request->patient_id;
        $patient->old_no = $request->old_no;
        $patient->name = $request->name;
        $patient->fname = $request->fname;
        $patient->gender = $request->gender;
        $patient->nic_no = $request->nic_no;
        $patient->dob = $request->dob;
        $patient->cell_no = $request->cell_no;
        $patient->phone_no = $request->phone_no;
        $patient->email = $request->email;
        $patient->address = $request->address;
        $patient->blood_group = $request->blood_group;
        $patient->entry_date = $request->entry_date;
        $patient->entry_user = $request->entry_user;
        $patient->remarks = $request->remarks;
        $patient->diagnosis = $request->diagnosis;
        $patient->department_id = $request->department_id;
        $patient->doctor_id = $request->doctor_id;
        $patient->shift = $request->shift;
        $patient->time = $request->time;
        $patient->rate_type = $request->rate_type;
        $patient->update();
        return redirect()->back()->with('success', 'Patient Updated Successfully');
    }

//    public function getDepartment(Request $request)
//    {
//        $input = $request->all();
//        $search_data = DB::select("select emp_name,emp_id from employees
//        where emp_status='Active' and department_id='" . $input['department_id'] . "'");
//        $output = [
//            'response' => [
//                'code' => 200,
//                'data' => $search_data
//            ]
//        ];
//        return response()->json($output);
//    }


    public function getDepartment(Request $request)
    {
        $input = $request->all();
//dd($input['doctor_id']);
//        $search_data=DB::select(" select d.department_name from employees e,departments d where e.department_id=d.department_id and emp_id='".$input['doctor_id']."' ");

//        $search_data = DB::select("select emp_name,emp_id from employees
//        where emp_status='Active' and department_id='" . $input['department_id'] . "'");
        $doctorId = $input['doctor_id'];
//        $search_data = Employee::where('emp_id', $doctorId)
//            ->with('department')
//            ->first()
//            ->department
//            ->department_name;
        $employee = Employee::where('emp_id', $doctorId)
            ->with('department')
            ->first();

        $departmentName = $employee->department->department_name;
        $departmentId = $employee->department->department_id;
        //dd($departmentId,$departmentName);
        //return $search_data;
        $output = [

                'dept_name' => $departmentName,
                'dept_id'=>$departmentId

        ];
        return response()->json($output);
    }

    public function patientCreateForm(Request $request){

        //dd($request->all());
        $dataa=$request->all();
        //dd($data);

        //dd($request);
        $data = HospitalPatient::latest('patient_id')->first();
        $tesla = substr($data->patient_id, 0, 5) + 1;
        $tesla1 = $tesla . '23';
        $dr_id = $request->doctor_id;

        // Patient Treatment ID


        $vYear = Carbon::now()->format('y');
        $vRoll = HospitalPatient::whereRaw("SUBSTR(patient_id, -2) = :p0", [$vYear])
                ->max(\DB::raw('TO_NUMBER(SUBSTR(patient_id, 1, LENGTH(patient_id)-2))')) ?? 0;
        $p7110PatientId = $vRoll + 1 . $vYear;

        // Patient Treatment ID


        $userprofile = $request->session()->get('userinfo');
        $todayDate = Carbon::now()->format('Y-m-d');
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $dob = Carbon::parse($request->dob)->format('Y-m-d');
            $dental_hospital_patient = HospitalPatient::create(
                [
                    'patient_id' => (int)$p7110PatientId,
                    'old_no' => (int)$request->old_no == null ? null : (int)$request->old_no,
                    'name' => $request->name,
                    'fname' => $request->fname,
                    'gender' => $request->gender,
                    'nic_no' => $request->nic_no,
                    'dob' => $dob,
                    'cell_no' => $request->cell_no,
                    'phone_no' => $request->phone_no,
                    'email' => $request->email,
                    'address' => $request->address,
                    'blood_group' => $request->blood_group,
                    'entry_date' => $todayDate,
                    'entry_user' => (int)$userprofile->emp_id,
                    'remarks' => $request->remarks,
                    'diagnosis' => $request->diagnosis,
                    'department_id' => $request->dept_id,
                    'doctor_id' => $dr_id,
                    'shift' => $request->shift,
                    'time' => $request->time,
                    'rate_type' => $request->rate_type
                ]
            );

//dd('insert successfully');
//            return redirect()->back()->with('success', 'Patient Profile Created Successfully');
        }

        // GET DATA FOR ALREADY REGISTER
        $date = date('Y-m-d');
        $register_already_list = HospitalPatient::select(DB::raw('hospital_patients.name as name, hospital_patient_treatments.*'))
            ->join('hospital_patient_treatments', 'hospital_patient_treatments.patient_id', '=', 'hospital_patients.patient_id')
            ->where('hospital_patients.entry_date', $date)
            ->where('hospital_patient_treatments.narration', 'Registration Charges')
            ->orderby('hospital_patients.patient_id','DESC')
            ->get();

        $itemRow="";
        foreach ($register_already_list as $key => $value) {
            $itemRow.='<tr>';
            $itemRow.='<td><a href="'.url('get_transaction_report').'/'. $value->transaction_id .'" target="_blank" >'. $value->transaction_id .'</a></td>';
            $itemRow.='<td>'. $value->patient_id .'</td>';
            $itemRow.='<td>'. $value->name .'</td>';
            $itemRow.='</tr>';
        }
        // dd($itemRow);
        // return back()->with('status','You have been assigned new rights.');
        return response()->json(['success' => 200, 'itemRow' => $itemRow]);

        // $output =200;
        // return response()->json($output);
    }
}
