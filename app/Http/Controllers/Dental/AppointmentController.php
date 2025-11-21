<?php

namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Dental\HospitalPatient;
use App\Models\Employee;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use PDF;

class AppointmentController extends Controller
{
    public function list(Request $request)
    {
        $data = DB::table('UMS_DENTAL_APPOINTMENTS')->get();
        $today = now()->toDateString();
        $appoint = [];
        $appointments = Appointment::with(['employees' => fn ($q) => $q->where('emp_id', '>', 0)])
            ->join('departments', 'UMS_DENTAL_APPOINTMENTS.department_id', '=', 'departments.department_id')
            ->join('HOSPITAL_TREATMENTS_LIST', 'UMS_DENTAL_APPOINTMENTS.TREATMENT_ID', '=', 'HOSPITAL_TREATMENTS_LIST.TREATMENT_ID')
            ->where('appointment_date', $today)
            ->where('doctor_id', '>', 0)
            ->get();

        $today = now()->startOfDay();
        $endDate = $today->copy()->addDays(10)->endOfDay();

        $appointment = Appointment::with('employees')
            ->join('departments', 'UMS_DENTAL_APPOINTMENTS.department_id', '=', 'departments.department_id')
            ->join('HOSPITAL_TREATMENTS_LIST', 'UMS_DENTAL_APPOINTMENTS.TREATMENT_ID', '=', 'HOSPITAL_TREATMENTS_LIST.TREATMENT_ID')
            ->whereBetween('appointment_date', [$today, $endDate])->get();

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $statusFilter = $request->input('status');

        $query = Appointment::with('employees')
            ->join('departments', 'UMS_DENTAL_APPOINTMENTS.department_id', '=', 'departments.department_id')
            ->join('HOSPITAL_TREATMENTS_LIST', 'UMS_DENTAL_APPOINTMENTS.TREATMENT_ID', '=', 'HOSPITAL_TREATMENTS_LIST.TREATMENT_ID');

        if ($startDate && $endDate) {
            $query->whereBetween('appointment_date', [$startDate, $endDate]);
        }

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $appoint = $query->get();

        return view('dental.appointment_form.list', compact('data', 'appointments', 'appointment', 'startDate', 'endDate', 'query', 'appoint', 'statusFilter'));
    }

    public function confirmAppointment(Request $request)
    {
        $appointmentId = $request->input('appointmentId');
        $reason = $request->input('reason');

        $appointment = Appointment::find($appointmentId);

        if (!$appointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }
        if ($appointment->status === 'Cancelled') {

            $appointment->status = 'Confirmed';
            $appointment->reason = null;
        } else {
            $appointment->status = 'Cancelled';
            $appointment->reason = $reason;
        }
        $appointment->save();

        return response()->json(['message' => 'Appointment Confirmed Successfully!']);
    }

    public function cancelAppointment(Request $request)
    {
        $appointmentId = $request->input('appointmentId');
        $cancellationReason = $request->input('reason');

        $appointment = Appointment::find($appointmentId);

        if (!$appointment) {
            return response()->json(['error' => 'Appointment not found'], 404);
        } else {
            $appointment->status = 'Cancelled';
            $appointment->reason = $cancellationReason;
            $appointment->save();

            return response()->json(['message' => 'Appointment Cancelled Successfully!']);
        }
    }

    public function create()
    {
        $data = DB::table('UMS_DENTAL_APPOINTMENTS')->get();
        $doctors = Employee::all();
        $departments = DB::select("select department_name,department_id,department_short_name
        from departments where faculty_id=5 and institute_id=15
        order by department_id");
        $ot_assigned_treatments = DB::select("select treatment_name,treatment_id from hospital_treatments_list order by treatment_name ");


        return view("dental.appointment_form.create")->with([
            'departments' => $departments, 'ot_assigned_treatments' => $ot_assigned_treatments,
            'doctors' => $doctors, 'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $data = [];

        // Validation
        $validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'father_name' => 'required',
            'phone_no' => 'required',
            // 'alt_phone_no' => 'required',
            // 'tel_phone_no' => 'required',
            'patient_id' => 'required',
            'age' => 'required',
            'gender' => 'required',
            'department_id' => 'required',
            'doctor_id' => 'required',
            'treatment_id' => 'required',
            'appointment_date' => 'required',
            'time_from' => 'required',
            'time_to' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = Appointment::create(
            [
                'full_name' => strtoupper($data['full_name']),
                'father_name' => strtoupper($data['father_name']),
                'phone_no' => strtoupper($data['phone_no']),
                'alt_phone_no' => strtoupper($data['alt_phone_no']),
                'tel_phone_no' => strtoupper($data['tel_phone_no']),
                'patient_id' => strtoupper($data['patient_id']),
                'age' => strtoupper($data['age']),
                'gender' => strtoupper($data['gender']),
                'department_id' => (int)($data['department_id']),
                'doctor_id' => strtoupper($data['doctor_id']),
                'treatment_id' => (int)($data['treatment_id']),
                'appointment_date' => Carbon::parse($data['appointment_date'])->format('Y-m-d'),
                'time_from' => strtoupper($data['time_from']),
                'time_to' => strtoupper($data['time_to']),
                'created_by' => auth()->id()
            ]
        );

        return redirect('/appointment/form')->with('success', 'Appointment Confirmed !');
    }

    public function edit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $doctors = Employee::all();
        $departments = DB::select("select department_name,department_id,department_short_name
       from departments where faculty_id=5 and institute_id=15
       order by department_id");
        $ot_assigned_treatments = DB::select("select treatment_name,treatment_id from hospital_treatments_list order by treatment_name ");
        //    $input= $request->all();
        // $id=base64_decode($input['id']);
        // $data = Appointment::find($id);
        $data = DB::table('UMS_DENTAL_APPOINTMENTS')->select('*')->where('id', $id)->first();
        // dd($data);
        return view("dental.appointment_form.edit")->with(['data' => $data, 'departments' => $departments, 'ot_assigned_treatments' => $ot_assigned_treatments, 'doctors' => $doctors]);
    }

    public function editstore(Request $request, $id)
    {
        // $input=$request->all();
        // $id=base64_decode($input['id']);
        // Validation
        $validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'father_name' => 'required',
            'phone_no' => 'required',
            // 'alt_phone_no' => 'required',
            // 'tel_phone_no' => 'required',
            'patient_id' => 'required',
            'age' => 'required',
            'gender' => 'required',
            'department_id' => 'required',
            'doctor_id' => 'required',
            'treatment_id' => 'required',
            'appointment_date' => 'required',
            'time_from' => 'required',
            'time_to' => 'required',
        ]);

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        //   $id=base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = Appointment::find($id);
        $edit_data->full_name = strtoupper($input['full_name']);
        $edit_data->father_name = strtoupper($input['father_name']);
        $edit_data->phone_no = strtoupper($input['phone_no']);
        $edit_data->alt_phone_no = strtoupper($input['alt_phone_no']);
        $edit_data->tel_phone_no = strtoupper($input['tel_phone_no']);
        $edit_data->patient_id = strtoupper($input['patient_id']);
        $edit_data->age = strtoupper($input['age']);
        $edit_data->gender = strtoupper($input['gender']);
        $edit_data->department_id = (int)($input['department_id']);
        $edit_data->doctor_id = strtoupper($input['doctor_id']);
        $edit_data->treatment_id = (int)($input['treatment_id']);
        $edit_data->appointment_date = Carbon::parse($input['appointment_date'])->format('Y-m-d');
        $edit_data->time_from = strtoupper($input['time_from']);
        $edit_data->time_to = strtoupper($input['time_to']);
        $edit_data->updated_by = auth()->id();
        $edit_data->save();

        return redirect('/appointment/list')->with('success', 'Appointment Updated Successfully');
    }

    public function ChecktimeSlotsAjax(Request $request)
    {
        $data = [];
        $data = $request->all();
        $response = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', Carbon::parse($data['appointment_date'])->format('Y-m-d'))
            ->where(function ($query) use ($data) {
                $query->whereBetween(
                    'time_from',
                    [$data['time_from'], $data['time_to']]
                )
                    ->orWhere(function ($q) use ($data) {
                        $q->where('time_from', '<', $data['time_from']);
                        $q->where('time_to', '>',  $data['time_to']);
                    });
                $query->orWhereBetween('time_to',  [$data['time_from'], $data['time_to']]);
            })->exists();

        // dd($response);
        if ($response) return response()->json(['status' => 200, 'data' => true], 200);

        return response()->json(['status' => 421, 'data' => false], 200);
    }

    public function getDepartment(Request $request)
    {
        $input = $request->all();

        $search_data = DB::select("select emp_name,emp_id from employees
        where emp_status='Active' and department_id='" . $input['department_id'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function searchAppointment(Request $request)
    {
        $appointmentData = DB::table('dental_patient_profile as a')
        ->leftJoin('hospital_patients as b', 'a.record_no', '=', 'b.patient_id')
        ->where('a.record_no', $request->pat_id)
        ->select('a.*', 'b.dpp_flag') 
        ->first();
        
        if(!empty($appointmentData->dpp_flag)){
            $appointmentData->health_condition = DB::table('dental_patient_health_condition')->where('record_no', $request->pat_id)->get()->toArray();
        }
        // dd($appointmentData);
    
        $appointmentData->dob = $appointmentData->dob ? Carbon::parse($appointmentData->dob)->format('m/d/Y') : null;
if(!empty($appointmentData->department_id)){

    $doc = DB::table('employees as a')
    ->leftJoin('hospital_patients as b', 'a.emp_id', '=', 'b.doctor_id')
    ->select('a.emp_name', 'a.emp_id')
    ->where('a.emp_status', 'Active')
    ->where('a.department_id', $appointmentData->department_id)
    ->orderBy('a.emp_name', 'ASC')
    ->distinct('a.emp_id')
    ->get();


    $doctorDropdown = '<option value="">------ Select Doctor ------</option>';
    foreach ($doc as $d) {
        $selected = ($appointmentData->doctor_id == $d->emp_id) ? 'selected' : '';
        $doctorDropdown .= '<option value="' . $d->emp_id . '" ' . $selected . '>' . $d->emp_name . '</option>';
    }
}else{
    $doc = DB::table('employees as a')
    ->leftJoin('hospital_patients as b', 'a.emp_id', '=', 'b.doctor_id')
    ->select('a.emp_id', 'a.emp_name') // Ensure correct column order
    ->where('a.emp_status', 'Active')
    ->orderBy('a.emp_name', 'ASC')
    ->distinct()
    ->get();

    $doctorDropdown = '<option value="">------ Select Doctor ------</option>';
    foreach ($doc as $d) {
        $doctorDropdown .= '<option value="' . $d->emp_id . '" >' . $d->emp_name . '</option>';
    }
}

    // dd($doctorDropdown);
    
    // Return JSON response
    if ($appointmentData) {

        return response()->json([
            'status' => 200, 
            'appointmentData' => $appointmentData, 
            'doctorDropdown' => $doctorDropdown
        ]);
    } else {
        return response()->json(['status' => 404]);
    }
}
    
    

    public function print(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $pat_data = Appointment::where('id', $id)->with('employees')
            ->join('departments', 'UMS_DENTAL_APPOINTMENTS.department_id', '=', 'departments.department_id')
            ->join('HOSPITAL_TREATMENTS_LIST', 'UMS_DENTAL_APPOINTMENTS.TREATMENT_ID', '=', 'HOSPITAL_TREATMENTS_LIST.TREATMENT_ID')
            ->first();

        $name = strtoupper($pat_data->full_name);

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Appointment');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $userutl = url("/public/assets/images/dental-logo.jpg");

        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 0, 0, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';

        PDF::SetFont('times', '', 11);
        PDF::Text(14, 3, "HU DENTAL HOSPITAL");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 10);
        PDF::Text(16, 7,  "HCM&D,FH&MS");

        PDF::SetFont('times', '', 12);
        PDF::line(20, 18, 43, 18);
        PDF::Text(19, 13, "Appointment");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 20, "Patient ID: " . $pat_data->patient_id . "");


        PDF::SetFont('times', '', 10);
        PDF::Text(2, 25, "Doctor Name: " . $pat_data->doctor_id . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 30, "Treatment: " . $pat_data->treatment_name . " ");

        PDF::SetFont('times', '', 12);
        PDF::line(20, 39, 53, 39);
        PDF::Text(19, 34, "Patient Information");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 40, "Name: " . $name . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 45, "Father Name: " . $pat_data->father_name . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 50, "Age: " . $pat_data->age . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(20, 50, "Gender: " . $pat_data->gender . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 55, "Mobile no: " . $pat_data->phone_no . " ");


        // if (!empty($pat_data->alt_phone_no)) {
        //     PDF::SetFont('times', '', 10);
        //     PDF::Text(2, 55, "Alternate No: " . $pat_data->alt_phone_no);
        // }

        // if (!empty($pat_data->tel_phone_no)) {
        //     PDF::SetFont('times', '', 10);
        //     PDF::Text(2, 55, "Telephone No: " . $pat_data->alt_phone_no);
        // }

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 60, "Appoinment Date: " . date("d-M-Y", strtotime($pat_data->appointment_date)) . " ");

        PDF::SetFont('times', '', 10);
        PDF::Text(2, 65, "Appointment Time: " . $pat_data->time_from . "-" . $pat_data->time_to . "");

        // PDF::SetFont('times','', 10);
        // PDF::Text(2, 70, "Time IN:  ".$pat_data->time_in." ");

        // PDF::SetFont('times','', 10);
        // PDF::Text(2, 65, "Vehicle NO: ".$pat_data->vehicle_no." ");

        PDF::line(0, 70, 62, 70);

        $style = array(
            'position' => '',
            'align' => 'C',
            'stretch' => false,
            'fitwidth' => true,
            'cellfitalign' => '',
            'border' => false,
            'hpadding' => 'auto',
            'vpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255),
            'text' => false,
            'font' => 'helvetica',
            'fontsize' => 8,
            'stretchtext' => 6
        );

        PDF::write1DBarcode($pat_data->patient_id . '-' . $pat_data->patient_id, 'C39', 4, 70, 62, 12, 0.4, $style, 'N');

        PDF::SetFont('times', '', 9);
        PDF::Text(3, 81, "Designed By: AI Lab Hamdard University");

        PDF::line(0, 86, 62, 86);

        PDF::Output('HU-' . $pat_data->full_name . '.pdf', 'I');
    }
}
