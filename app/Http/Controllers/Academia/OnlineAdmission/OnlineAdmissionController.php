<?php

namespace App\Http\Controllers\Academia\OnlineAdmission;

use PDF;
use App\Models\College\ClgStdSibling;
use Illuminate\Http\Request;
use App\Exports\AdmissionFormExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Academia\AdmissionInquiry;
use App\Models\Academia\InquiryAcademicDetail;
use App\Models\Academia\AdmissionInquiryFollowup;
use App\Models\Transports\StudentBankVoucherDetail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use DataTables;
use Carbon\Carbon;

class OnlineAdmissionController extends Controller
{
    //

    //
    public function addmissionAplicantList(Request  $request)
    {
        //        dd($request);
        $emp = $request->session()->get('userinfo');
        //        dd($emp);
        //dd($data);

        //        dd($data);
        if ($request->ajax()) {
            $data = DB::select("select a.inquiry_date,a.student_name,a.father_name,a.student_cell_no,a.student_email,a.LAT,
a.inquiry_id as Applicant_id,
a.student_nic,
(select project_short_name from projects where project_id=a.project_id) as Project,
(select faculty_short_name from faculties where faculty_id=a.faculty_id) as Faculty,
(select program_short_name from programs where program_id=a.program_id) as Program,
'Pref-1: '||(select program_short_name from programs where program_id=a.program_id)||','||
'Pref-2: '||(select program_short_name from programs where program_id=a.program_id2)||','||
'Pref-3: '||(select program_short_name from programs where program_id=a.program_id3)||','||
'Pref-4: '||(select program_short_name from programs where program_id=a.program_id4)||','||
'Pref-5: '||(select program_short_name from programs where program_id=a.program_id5)||','
as Program_Preference,
case
when (Select count(*) from student_Bank_voucher_Detail where student_email=a.student_email and status='Posted')>=1 then
    'Paid Voucher'
when (Select count(*) from student_Bank_voucher_Detail where student_email=a.student_email and status='Pending')>=1 then
    'Unpaid Voucher'
else
    'No Voucher'
end Status,
a.test_center,
a.test_time,
a.offer_type,
a.permanent_address,
listagg (c.qualification||' ('||b.obtained_marks||'/'||b.total_marks||'='||round(b.obtained_marks/b.total_marks*100,2)||'% ,CGPA='||b.cgpa||'), ') WITHIN GROUP(ORDER BY b.sno,c.qualification_id) as Qualification

from admission_inquiry a,inquiry_academic_detail b,emp_qualification c
where a.student_email=b.student_email
and b.qualification_id=c.qualification_id(+)
and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
--and inquiry_id in (23411,23410,23409,23406)
and offer_type in ('Fall-2021','Spring-2022')
group by a.inquiry_date,a.student_name,a.father_name,a.student_cell_no,a.student_email,a.LAT,a.inquiry_id,a.student_nic,a.project_id,a.faculty_id,a.program_id,
a.program_id2,a.program_id3,a.program_id4,a.program_id5,a.student_email,a.test_center,a.test_time,a.offer_type,a.permanent_address
order by inquiry_date desc,inquiry_id  desc");
            //            dd($data);
            return Datatables::of($data)->addIndexColumn()
                //                ->addColumn('action', function($row){
                //                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm">View</a>';
                //                    return $btn;
                //                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('academia.onlineadmission.online_admission');
    }

    // Read Employee record by ID




    //    *******************ADMISSION FOM LIST**************************************
    public function admissionFormList(Request $request)
    {
        // dd($request->all());
        $empId = $request->session()->get('userinfo');
        $faculty = DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from table(populate_faculties('" . $empId->emp_id . "')))
        order by faculty
        ");
        $program = DB::select("select program_short_name as program,program_id
        from programs
        order by program");
        // $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        //        dd($offer_type);
        $offer_type = DB::select("
        SELECT year AS a, year AS b
        FROM offer_types
        WHERE year NOT LIKE 'Summer-%'
        ORDER BY TO_NUMBER(SUBSTR(year, -4)) DESC, sno
        ");
            //        dd($offer_type);
        $searchApplicantByName = $request->searchApplicantByName ?? '';
        $searchTerm = "";
        $searchFacultyTerm = "";
        $searchProgramTerm = "";
        $searchOfferType = "";
        if (isset($request->submitbtn)) {
            $searchTerm = $request->input('query');
            $searchFacultyTerm = $request->input('faculty_id');
            $searchProgramTerm = $request->input('program_id');
            $searchOfferType = $request->input('offer_types');
            //dd($searchOfferType);
            //            $serchvalue=$request->input('searchvalue');
            //            dd($serchvalue);
            $builder = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,program_id,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, last_updated, student_province, permanent_address, 'Print' as Print")
                ->from('admission_inquiry as a')
                ->whereIn('project_id', function ($query) use ($empId) {
                    $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
                })
                ->whereIn('faculty_id', function ($query) use ($empId) {
                    $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
                });
            //dd($builder);
            if (!empty($searchFacultyTerm)) {
                $builder->where('faculty_id', $searchFacultyTerm);
            }

            // if (!empty($searchTerm)) {

            //     if (is_numeric($searchTerm)) {
            //         $builder->where('inquiry_id', '=', $searchTerm)
            //             ->orWhere('student_cell_no', '=', $searchTerm)
            //             ->orWhere('student_nic', '=', $searchTerm);
            //     } else {
            //         $builder->orWhere('student_email', '=', $searchTerm);

            //         // $builder->where('student_name', '=', $searchTerm);

            //     }
            // }

            // if (!empty($searchApplicantByName)) {
            //     // dd($searchApplicantByName);
            //         $builder->where('student_name', 'LIKE', '%' . $searchApplicantByName . '%')
            //         ->orwhere('student_email', 'LIKE', '%' . $searchApplicantByName . '%')
            //         ->orwhere('inquiry_id', '=', $searchTerm)
            //         ->orWhere('student_cell_no', '=', $searchTerm)
            //         ->orWhere('student_nic', '=', $searchTerm);
            // }

            if (!empty($searchProgramTerm)) {
                $builder->where('program_id', 'LIKE', '%' . $searchProgramTerm . '%');
            }
            if (!empty($searchOfferType)) {
                $builder->where('offer_type', 'LIKE', '%' . $searchOfferType . '%');
            }

            $query = $builder->orderby('inquiry_id', 'desc')->paginate(20);
                    //    dd($query);
            //dd($searchFacultyTerm);
            //            $query = AdmissionInquiry::where('inquiry_id', 'LIKE', '%' . $searchTerm . '%')->paginate(20);
            //            dd($results);
            //            $query = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,
            //        (select project_short_name from projects where project_id = a.project_id) as Project,
            //        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
            //        (select program_short_name from programs where program_id = a.program_id) as Program,
            //        case
            //            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            //            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            //            else 'No Voucher'
            //        end as Status,
            //        test_center, test_time, offer_type, to_char(last_updated, 'DD-FMMonth-YYYY') as last_updated, student_province, permanent_address, 'Print' as Print")
            //                ->from('admission_inquiry as a')
            //                ->whereIn('project_id', function ($query) use ($empId) {
            //                    $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
            //                })
            //                ->whereIn('faculty_id', function ($query) use ($empId) {
            //                    $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
            //                })
            //                ->where('faculty_id', $searchFacultyTerm )
            ////            ->orderByDesc('inquiry_date')
            //                ->Orwhere('inquiry_id', 'LIKE', '%' . $searchTerm . '%')
            //                ->orderby('inquiry_id','desc')
            //                ->paginate(20);
            ////            dd($query);
        } else {


            $query = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,program_id,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type,last_updated, student_province, permanent_address, 'Print' as Print")
                ->from('admission_inquiry as a')
                ->whereIn('project_id', function ($query) use ($empId) {
                    $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
                })
                ->whereIn('faculty_id', function ($query) use ($empId) {
                    $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
                })
                //            ->orderByDesc('inquiry_date')
                ->orderby('inquiry_id', 'desc')
                ->paginate(20);

            //dd($query);
            // Access the    query results and pagination information

        }

        $results = $query->items();
        $pagination = $query->links();
        // dd($pagination);
        return view('academia.onlineadmission.admission_form_list', compact(
            'query',
            'searchTerm',
            'faculty',
            'searchFacultyTerm',
            'program',
            'searchProgramTerm',
            'offer_type',
            'searchOfferType',
            'searchApplicantByName'
        ));
    }

    public function offer_letter_amount_update(Request $request)
    {
        $empId = $request->session()->get('userinfo');
        $data = DB::table('programs')->where('program_id', $request->program_id_m)->update([
            'offer_letter_amount' => $request->offer_letter_amount,
            'entry_user_offer_letter_amount' => $empId->emp_id
        ]);
        // dd($data);
        return back()->with('success', 'Offer Letter Amount Updated Successfully');
    }
    function convert_number($number)
    {
        if (($number < 0) || ($number > 999999999)) {
            throw new Exception('Number is out of range');
        }
        $giga = floor($number / 1000000);
        // Millions (giga)
        $number -= $giga * 1000000;
        $kilo = floor($number / 1000);
        // Thousands (kilo)
        $number -= $kilo * 1000;
        $hecto = floor($number / 100);
        // Hundreds (hecto)
        $number -= $hecto * 100;
        $deca = floor($number / 10);
        // Tens (deca)
        $n = $number % 10;
        // Ones
        $result = '';
        if ($giga) {
            $result .= $this->convert_number($giga) .  'Million';
        }
        if ($kilo) {
            $result .= (empty($result) ? '' : ' ') . $this->convert_number($kilo) . ' Thousand';
        }
        if ($hecto) {
            $result .= (empty($result) ? '' : ' ') . $this->convert_number($hecto) . ' Hundred';
        }
        $ones = array('', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eightteen', 'Nineteen');
        $tens = array('', '', 'Twenty', 'Thirty', 'Fourty', 'Fifty', 'Sixty', 'Seventy', 'Eigthy', 'Ninety');
        if ($deca || $n) {
            if (!empty($result)) {
                $result .= ' and ';
            }
            if ($deca < 2) {
                $result .= $ones[$deca * 10 + $n];
            } else {
                $result .= $tens[$deca];
                if ($n) {
                    $result .= '-' . $ones[$n];
                }
            }
        }
        if (empty($result)) {
            $result = 'zero';
        }
        return $result;
    }

    //    *******eDIT ADMIIISSION FORM DATA*******************************
    public function editApplicantInfo(Request $request)
    {
        // dd($request->applicant_id);
        ## Read POST data
        $applicant_id = $request->applicant_id;
        $admissioan_id = AdmissionInquiry::where('inquiry_id', $applicant_id)->get();
        //    dd($admissioan_id[0]->dob);
        $formattedDate = Carbon::parse($admissioan_id[0]->dob)->format('d-M-Y');
        $qualif = DB::select("select qualification,qualification_id
        from emp_qualification
        --where qualification_id in (select qualification_id from program_eligibility_crieteria where QUALIFICATION_ID !=101)
        where qualification_id in (select qualification_id from program_eligibility_crieteria where qualification_id not in (101,47))
        or qualification_id in (3,89,90,120)
        order by decode(qualification_type,'Matric',1,'Intermediate',2,3,'Associate Degree Program',4),upper(qualification)");
        //        dd($qualif);
        $subject = DB::select("select sub_name,sub_id
        from emp_qualification_subject
        where sub_id in (select sub_id from program_eligibility_crieteria)
        or sub_id in (37,74)
        order by upper(sub_name)");
        //        dd($qualif);
        return view('academia.onlineadmission.edit_admission_without_payment', compact('admissioan_id', 'qualif', 'subject', 'formattedDate'));
    }

    public function editApplicantInfoPrintVoucher($id)
    {


        $session_data = DB::table('admission_inquiry')->where('inquiry_id', '=', $id)->first();

        $acc_id = 1109;

        if ($session_data->project_id == 4) {
            $acc_id = 1072;
        } else {
            $acc_id = 1109;
        }

        $bank_details = DB::table('DETAIL_CHART_OF_ACCOUNTS')
            ->where('detail_account_id', $acc_id)
            ->select('account_no', 'branch_name', 'category')
            ->first();

        //        $bank_details = DB::table('DETAIL_CHART_OF_ACCOUNTS')
        //            ->where('detail_account_id', 1109)
        //            ->select('account_no', 'branch_name', 'category')
        //            ->first();
        $voucher = DB::table('STUDENT_BANK_VOUCHER_DETAIL')
            ->leftJoin('ADMISSION_INQUIRY', 'ADMISSION_INQUIRY.student_email', '=', 'STUDENT_BANK_VOUCHER_DETAIL.student_email')
            ->where('STUDENT_BANK_VOUCHER_DETAIL.student_email', '=', $session_data->student_email)
            ->first();

        $faculty_name = DB::table('faculties')
            ->leftJoin('ADMISSION_INQUIRY', 'ADMISSION_INQUIRY.faculty_id', '=', 'faculties.faculty_id')
            ->where('ADMISSION_INQUIRY.student_email', '=', $session_data->student_email)
            ->first();

        $project_name = DB::table('projects')
            ->leftJoin('ADMISSION_INQUIRY', 'ADMISSION_INQUIRY.faculty_id', '=', 'projects.project_id')
            ->where('ADMISSION_INQUIRY.student_email', '=', $session_data->student_email)
            ->first();

        //        dd($project_name->project_short_name);

        $faculty_name = DB::table('faculties')
            ->leftJoin('ADMISSION_INQUIRY', 'ADMISSION_INQUIRY.faculty_id', '=', 'faculties.faculty_id')
            ->where('ADMISSION_INQUIRY.student_email', '=', $session_data->student_email)
            ->first();

        $amount_in_words = $this->convert_number($voucher->amount);
        //        dd($amount_in_words);

        return view('academia.onlineadmission.applicant-voucher', ['bank_details' => $bank_details, 'faculty_name' => $faculty_name->faculty_short_name, 'voucher' => $voucher, 'amount_in_words' => $amount_in_words, 'project_name' => $project_name->project_short_name]);
    }
    public function manualAdmissionEntryGeneralInfo(Request $request)
    {
        //dd($request);
        //        $formattedDate = Carbon::parse($admissioan_id[0]->dob)->format('d-M-Y');
        $qualif = DB::select("select qualification,qualification_id
        from emp_qualification
        --where qualification_id in (select qualification_id from program_eligibility_crieteria where QUALIFICATION_ID !=101)
        where qualification_id in (select qualification_id from program_eligibility_crieteria where qualification_id not in (101,47))
        or qualification_id in (3,89,90,120)
        order by decode(qualification_type,'Matric',1,'Intermediate',2,3,'Associate Degree Program',4),upper(qualification)");
        $subject = DB::select("select sub_name,sub_id
        from emp_qualification_subject
        where sub_id in (select sub_id from program_eligibility_crieteria)
        or sub_id in (37,74)
        order by upper(sub_name)");
        $offer_type = DB::select("select offer_type,offer_type as offer_type_display from Admission_inquiry_Offer_type");
        //        dd($offer_type);
        $values = [];
        $project = DB::select("select project,project_id
        from projects
        where project_id in (select project_id from admission_inquiry_programs group by project_id)
        --or Project_id='1'
        order by project_id");
        $inquiry_id = "";
        $admissioan_id = [];
        $parameters = [];
        return view('academia.onlineadmission.manual_admission_entry', compact(
            'offer_type',
            'qualif',
            'subject',
            'values',
            'project',
            'inquiry_id',
            'admissioan_id',
            'parameters'
        ));
    }

    public function actualAdmissionReport(Request $request)
    {

        if (isset($request->from_date) && isset($request->offer_type) &&  isset($request->to_date)) {
            //            dd($request->date);
            $date_from = Carbon::parse($request->from_date)->format('Y-m-d');
            $date_to = Carbon::parse($request->to_date)->format('Y-m-d');
            //dd($date_to, $date_from);
            $offer_type = $request->offer_type . Carbon::parse($request->date)->format('Y');

            $data = DB::select("select student_id,student_name,student_cell_no,
                                        father_name,project,faculty,program,admission_date,
class_offer_type,status,
(select sum(dr) from student_ledger where student_id=a.student_id) as dr,
(select sum(cr) from student_ledger where student_id=a.student_id) as cr
from students_enrollment_report a
    where admission_date between '$date_from' and '$date_to'
and class_offer_type='Fall2023'");
            //dd($data);

            //        dd("select student_id,student_name,student_cell_no,father_name,project,faculty,program,admission_date,
            //class_offer_type,status,
            //(select sum(dr) from student_ledger where student_id=a.student_id) as dr,
            //(select sum(cr) from student_ledger where student_id=a.student_id) as cr
            //from students_enrollment_report a
            //    where admission_date between '$date_from' and '$date_to'
            //and class_offer_type='$offer_type'");
            return view('academia.onlineadmission.online-admission-report', ['data' => $data]);
        }
        return view('academia.onlineadmission.online-admission-report');
    }

    public function searchApplicant(Request $request)
    {
        //        dd($request);
        $searchTerm = $request->input('query');

        $results = AdmissionInquiry::where('inquiry_id', 'LIKE', '%' . $searchTerm . '%')->get();
        dd($results);
        return view('academia.onlineadmission.admission_form_list', compact('query', 'results'));

        //        return view('search.results', compact('results'));
    }
    public function storeManualAdmissionEntryGeneralInfo(Request $request)
    {
        //        dd($request);
        $file =  request()->file('pic');
        //     dd($file);
        $fileSize = $file->getSize();
        //         dd($fileSize);
        if ($fileSize > 16384) {
            return back()->with('errors', 'The image size should be no more than 16KB.');
        }
        $fileContent = file_get_contents($file->getRealPath());
        // $check_img_exist=DB::table('admission_inquiry')->where('inquiry_id',$request->inquiry_id)->first();
        $hexContent = bin2hex($fileContent);
        //        dd($hexContent);
        $applicant_id = DB::select("select max(inquiry_id)+1
        as inquiry_id,to_date(sysdate) as inquiry_date from admission_inquiry");
        //        dd($applicant_id[0]->inquiry_id);
        $inquiry_id = intval($applicant_id[0]->inquiry_id);
        //        dd($inquiry_id);
        $date = date('d-M-Y', strtotime($applicant_id[0]->inquiry_date));
        //        dd($date);
        $qualif = DB::select("select qualification,qualification_id
        from emp_qualification
        --where qualification_id in (select qualification_id from program_eligibility_crieteria where QUALIFICATION_ID !=101)
        where qualification_id in (select qualification_id from program_eligibility_crieteria where qualification_id not in (101,47))
        or qualification_id in (3,89,90,120)
        order by decode(qualification_type,'Matric',1,'Intermediate',2,3,'Associate Degree Program',4),upper(qualification)");
        //        dd($qualif);
        $subject = DB::select("select sub_name,sub_id
        from emp_qualification_subject
        where sub_id in (select sub_id from program_eligibility_crieteria)
        or sub_id in (37,74)
        order by upper(sub_name)");
        //        dd($subject);
        $offer_type = DB::select("select offer_type,offer_type as offer_type_display from Admission_inquiry_Offer_type");
        //        dd($offer_type);
        $project = DB::select("select project,project_id
        from projects
        where project_id in (select project_id from admission_inquiry_programs group by project_id)
        --or Project_id='1'
        order by project_id");
        $query = "INSERT INTO admission_inquiry (
    student_name, father_name, student_nic, dob, student_cell_no, student_email, inquiry_id,
    test_center, test_time, lat, offer_type, gender, how_did_you_haus, student_province,
    current_address, pic, inquiry_date
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $values = [
            $request->student_name,
            $request->father_name,
            $request->student_nic,
            $request->dob,
            $request->student_cell_no,
            $request->student_email,
            $inquiry_id,
            $request->test_center,
            $request->test_time,
            $request->lat,
            $request->offer_type,
            $request->gender,
            $request->how_did_you_haus,
            $request->student_province,
            $request->current_address,
            $hexContent,
            $date
        ];
        //        dd($query);
        $inquiry_data = DB::insert($query, $values);
        //        dd($values[0]->inquiry_id);
        //        dd($values[6]);
        $inquiry_id = $values[6];
        //        dd($values[6]);
        $admissioan_id = DB::select("SELECT * FROM admission_inquiry WHERE inquiry_id='" . $inquiry_id . "'");
        //        return view('academia.onlineadmission.manual_admission_entry',['inquiry_id' => $inquiry_id
        Session::put('appicant_id', $inquiry_id);
        echo Session::get('appicant_id');
        $parameters = [
            'success' => 'Successfully Added General Info',
            'inquiry_id' => $inquiry_id,
            'offer_type' => $offer_type,
            'qualif' => $qualif,
            'subject' => $subject,
            'project' => $project,
            'admissioan_id' => $admissioan_id
        ];
        //        dd($parameters[0]->inquiry_id);

        return redirect()->back()->with($parameters);
        //        return redirect()->back()->with('success', 'Successfully Added General Info.')->with('inquiry_id' => $inquiry_id,'offer_type' => $offer_type,'qualif' => $qualif,'subject' => $subject , 'project' => $project, 'admissioan_id'=>$admissioan_id);
    }

    public function exportAdmissionForm(Request $request)
    {
        // Retrieve the filtered data
        //        dd($request);
        $empId = $request->session()->get('userinfo');

        $searchTerm = $request->input('query');
        $searchFacultyTerm = $request->input('faculty_id');
        $searchProgramTerm = $request->input('program_id');
        $searchOfferType = $request->input('offer_types');




        $builder = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, to_char(last_updated, 'DD-FMMonth-YYYY') as last_updated, student_province, permanent_address, 'Print' as Print")
            ->from('admission_inquiry as a')
            ->whereIn('project_id', function ($query) use ($empId) {
                $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
            })
            ->whereIn('faculty_id', function ($query) use ($empId) {
                $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
            });
        //dd($builder);
        if (!empty($searchFacultyTerm)) {
            $builder->where('faculty_id', $searchFacultyTerm);
        }

        if (!empty($searchTerm)) {
            $builder->where('inquiry_id', 'LIKE', '%' . $searchTerm . '%');
        }
        if (!empty($searchProgramTerm)) {
            $builder->where('program_id', 'LIKE', '%' . $searchProgramTerm . '%');
        }
        if (!empty($searchOfferType)) {
            $builder->where('offer_type', 'LIKE', '%' . $searchOfferType . '%');
        }

        $query = $builder->orderby('inquiry_id', 'desc')->get();
        // Export filtered data
        //        if ($request->has('export_filtered')) {
        //        dd($query);
        return Excel::download(new AdmissionFormExport($query), 'filtered_products.xlsx');
        //        } else {
        //            return Excel::download(new AdmissionFormExport($queryall), 'all_products.xlsx');
        //        }
    }
    public function customSearchApplicant(Request $request)
    {
        $search = $request->search;
        $faculty_id = $request->faculty_id;
        // dd($request->faculty_id);
        $empId = $request->session()->get('userinfo');

        // dd($search);
        if ($search != null) {


        $data_list = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, last_updated, student_province, permanent_address, 'Print' as Print")
            ->from('admission_inquiry as a')
            ->where(function ($query) use ($search) {
                $query->where('inquiry_id', 'LIKE', '%' . $search . '%')
                    ->orWhereRaw("(select project_short_name from projects where project_id = a.project_id) LIKE ?", ['%' . strtoupper($search) . '%'])
                    ->orWhereRaw("(select faculty_short_name from faculties where faculty_id = a.faculty_id) LIKE ?", ['%' . strtoupper($search) . '%'])
                    ->orWhereRaw("(select program_short_name from programs where program_id = a.program_id) LIKE ?", ['%' . strtoupper($search) . '%'])
                    ->orWhere('student_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('student_cell_no', 'LIKE', '%' . $search . '%')
                    ->orWhere('student_email', 'LIKE', '%' . $search . '%');
            })
            ->whereIn('project_id', function ($query) use ($empId) {
                $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
            })
            ->whereIn('faculty_id', function ($query) use ($empId) {
                $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
            })
            ->orderby('inquiry_id', 'desc')->limit(100)->get();


        } else {
            $builder = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,download_status,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, last_updated, student_province, permanent_address, 'Print' as Print")
            ->from('admission_inquiry as a');

            if ($request->faculty_id!="0") {
                $builder->where('faculty_id',$request->faculty_id);
            }

            if ($request->program_id!="0") {
                $builder->where('program_id',$request->program_id);
            }

            if ($request->offer_type!="0") {
                $builder->where('offer_type',$request->offer_type);
            }

            $data_list = $builder->whereIn('project_id', function ($query) use ($empId) {
                $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
            })
            ->whereIn('faculty_id', function ($query) use ($empId) {
                $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
            })
            ->orderby('inquiry_id','desc')->limit(100)->get();
        }


        $html = '';
        foreach ($data_list as $key => $row) {
            $html .= '<tr>';

            // Add each cell data to the $html string
            // $html .= '<td></td>';
            $html .= '<td>' . $row->applicant_id . '</td>';
            $html .= '<td>' . date('d-M-Y', strtotime($row->inquiry_date)) . '</td>';
            $html .= '<td>' . $row->student_name . '</td>';
            $html .= '<td>' . $row->status . '</td>';
            $html .= '<td>' . $row->project . '</td>';
            $html .= '<td>' . $row->faculty . '</td>';
            $html .= '<td>' . $row->program . '</td>';
            $html .= '<td>' . $row->offer_type . '</td>';
            $html .= '<td>' . $row->student_cell_no . '</td>';
            // Add more cells as needed...

            // Adding the edit form cell
            $html .= '<td>';
            $html .= '<form action="' . url('acdemia/onlineadmission/edit-applicant-info') . '" method="GET">';
            $html .= '<input type="hidden" name="applicant_id" class="btn btn-primary btn-sm" value="' . $row->applicant_id . '">';
            $html .= '<input type="submit" name="edit" class="btn btn-primary btn-sm" value="Edit">';
            $html .= '</form>';
            $html .= '</td>';

            $html .= '<td>';
            $html .= isset($get_offer_letter_amount->offer_letter_amount)
                ? number_format($get_offer_letter_amount->offer_letter_amount)
                : '';
            $html .= '<a href="javascript:void(0);" class="offer_letter_amountc"
                        data-program_id="' . $row->program_id . '"
                        data-offer_letter_amount="' .
                        (isset($get_offer_letter_amount->offer_letter_amount)
                            ? $get_offer_letter_amount->offer_letter_amount
                            : '') . '">
                        &nbsp;&nbsp; <i class="fa fa-edit" style="font-size:17px"></i>
                      </a>';
            $html .= '</td>';

            $get_offer_letter_amount = DB::table('programs')
                                                    ->where('program_id', $row->program_id)
                                                    ->first();
                                                    if (isset($get_offer_letter_amount->offer_letter_amount) && $get_offer_letter_amount->offer_letter_amount != null) {


            if ($row->download_status == 'Yes') {
                $html .= '<td></td>';
            } else {
                $html .= '<td>';
                $html .= '<form action="' . url('/acdemia/onlineadmission/offer/letter') . '" method="GET">';
                $html .= '<input type="hidden" name="student_email" class="btn btn-circle" value="' . $row->student_email . '">';
                $html .= '<input type="hidden" name="applicant_id" class="btn btn-circle" value="' . $row->applicant_id . '">';
                $html .= '<input type="submit" name="print" class="btn btn-primary btn-sm" value="Print Offer Letter">';
                $html .= '</form>';
                $html .= '</td>';
            }
            } else {
                $html .= '<td><span class="badge badge-danger">
                                                    First Enter Offer Letter Amount than Print Offer Letter
                                                </span></td>';
            }
            $html .= '<td>' . $row->father_name . '</td>';
            $html .= '<td>' . $row->student_email . '</td>';
            $html .= '<td>' . $row->verification_code . '</td>';
            $html .= '<td>' . date('Y-m-d H:i', strtotime($row->last_updated)) . '</td>';
            $html .= '<td>' . $row->student_province . '</td>';
            $html .= '<input type="hidden" name="applicant_id" class="btn btn-primary btn-sm" value="' . $row->applicant_id . '">';
            // Adding the print form cell
            $html .= '<td>';
            $html .= '<form action="' . url('acdemia/onlineadmission/admiission-form-list-pdf') . '" method="GET">';
            $html .= '<input type="hidden" name="student_email" class="btn btn-circle" value="' . $row->student_email . '">';
            $html .= '<input type="hidden" name="applicant_id" class="btn btn-circle" value="' . $row->applicant_id . '">';
            $html .= '<input type="submit" name="print" class="btn btn-primary btn-sm" value="' . $row->print . '">';
            $html .= '</form>';
            $html .= '</td>';


            // Adding the reset password form cell
            $html .= '<td>';
            $html .= '<form action="' . url('/acdemia/onlineadmission/edit-applicant-info') . '?applicant_id=' . $row->applicant_id . '&edit=Edit" method="GET">';
            $html .= '<input type="hidden" name="student_email" class="btn btn-circle" value="' . $row->student_email . '">';
            $html .= '<input type="hidden" name="applicant_id" class="btn btn-circle" value="' . $row->applicant_id . '">';
            $html .= '<input type="submit" name="reset_password" class="btn btn-primary btn-sm" value="Reset Password">';
            $html .= '</form>';
            $html .= '</td>';

            // Closing the <tr> tag for this row
            $html .= '</tr>';
        }
        return response()->json([
            'search_data_list' => $html
        ]);
    }





    public function getfaculty(Request $request)
    {

        //         dd($request);

        $userprofile = $request->session()->get('userinfo');
        //        dd($request);
        // $employee_id=$userprofile->emp_id;
        $search_data = DB::select("select faculty,faculty_id
from faculties
where faculty_id in (select faculty_id from admission_inquiry_programs
                     where project_id='" . $request->project_id . "'
                     group by faculty_id)
order by faculty_id
");
        //dd($search_data);
        $output = [

            'response' => [

                'code' => 200,

                'data' => $search_data

            ]

        ];

        //        dd($output);

        return response()->json($output);
    }
    public function getApplicantProgram(Request $request)
    {
        //        dd($request);
        $search_data = DB::select("select program_name||' ('||duration_in_years||' Years )' as program_name,program_id
from programs
where
 ( program_id in (select program_id from admission_inquiry_programs where project_id='" . $request->project_id . "')
   and faculty_id='" . $request->faculty_id . "'
 )
order by program_id");
        $output = [

            'response' => [

                'code' => 200,

                'data' => $search_data

            ]

        ];

        //        dd($output);

        return response()->json($output);
    }
    public function storeApplicantProgramPrefrences(Request $request)
    {
        //        dd($request);
        //        $admissioan_id=DB::select("SELECT * FROM admission_inquiry WHERE inquiry_id='".$inquiry_id."'");
        AdmissionInquiry::where('inquiry_id', $request->inquiry_id) // Assuming $id is the ID of the record you want to update
            ->update([
                // 'student_email' => $request->student_email,
                'project_id' => $request->project_id,
                'faculty_id' => $request->faculty_id,
                'program_id' => $request->program_id,
                'program_id2' => $request->program_id2,
                'program_id3' => $request->program_id3,
                'program_id4' => $request->program_id4,
                'program_id5' => $request->program_id5,
            ]);

        return redirect()->back()->with('success', 'Successfuly Added Program Preferences');
    }
    public  function editFollowUp(Request $request)
    {
        //        dd($request);
        ## Read POST data
        $applicant_id = $request->applicant_id;

        $admissioan_id = AdmissionInquiry::where('inquiry_id', $applicant_id)->get();
        //    dd($admissioan_id[0]->dob);
        //        dd($admissioan_id);
        $formattedDate = Carbon::parse($admissioan_id[0]->dob)->format('d-M-Y');
        $qualif = DB::select("select qualification,qualification_id
        from emp_qualification
        --where qualification_id in (select qualification_id from program_eligibility_crieteria where QUALIFICATION_ID !=101)
        where qualification_id in (select qualification_id from program_eligibility_crieteria where qualification_id not in (101,47))
        or qualification_id in (3,89,90,120)
        order by decode(qualification_type,'Matric',1,'Intermediate',2,3,'Associate Degree Program',4),upper(qualification)");
        $subject = DB::select("select sub_name,sub_id
        from emp_qualification_subject
        where sub_id in (select sub_id from program_eligibility_crieteria)
        or sub_id in (37,74)
        order by upper(sub_name)");
        //        dd($qualif);
        $follow_up = DB::select("select

INQUIRY_ID,
FOLLOWUP_DATE,
ENTRY_USER,
(select emp_name from employees where emp_id=a.entry_user) as Counselor,
FOLLOWUP_REMARKS
from ADMISSION_INQUIRY_FOLLOWUP a
where inquiry_id='" . $applicant_id . "'
order by followup_date desc");
        return view('academia.onlineadmission.edit_applicant_follow_up', compact('admissioan_id', 'qualif', 'subject', 'formattedDate', 'follow_up'));
    }
    public  function formListPdf(Request $request)
    {



        //        dd($request->applicant_id);

        //dd($request);

        $student_id = $request->applicant_id;



        // set document information



        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'P');







        //dd($payment[0]->payment_method);



        //        dd($student_id);



        $data = DB::table('admission_inquiry')



            ->where('inquiry_id', $student_id)



            ->first();



        //         dd($data);



        $image_blob = DB::table('admission_inquiry')







            ->where('inquiry_id', $student_id)







            ->first();



        $inquiry_data = DB::table('inquiry_academic_detail')



            ->where('student_email', $request->student_email)->get();



        //dd($inquiry_data);



        if (isset($image_blob)) {







            $std_pic = $image_blob->pic;
        } else {







            $std_pic = "";
        }



        $dates = date('Y-m-d', time());

        if ($data->current_address == null) {

            $address = $data->permanent_address;
        } else {

            $address = $data->current_address;
        }

        $program1 = DB::select("select * from  programs where program_id='" . $data->program_id . "'");

        $program2 = DB::select("select * from  programs where program_id='" . $data->program_id2 . "'");

        $program3 = DB::select("select * from  programs where program_id='" . $data->program_id3 . "'");

        $program4 = DB::select("select * from  programs where program_id='" . $data->program_id4 . "'");

        $program5 = DB::select("select * from  programs where program_id='" . $data->program_id5 . "'");

        // dd($program1[0]->program_id);
        $program_types = "";

        $program_type_1 = DB::select("select program_id,program_type from programs
                      where program_id='" . $program1[0]->program_id . "'");
        //   dd($program1[0]->program_id);
        // dd($program_type[0]->program_type);
        if ($program2 != null) {

            $p2 = $program2[0]->program_name;
            $program_type = DB::select("select program_id,program_type from programs
            where  program_id='" . $program2[0]->program_id . "'");
            if ($program_type != null) {
                $program_types = $program_type[0]->program_type;
            }
        } else {

            $p2 = "";
        }

        if ($program3 != null) {

            $p3 = $program3[0]->program_name;
            $program_type = DB::select("select program_id,program_type from programs
            where program_id='" . $program3[0]->program_id . "'");
            if ($program_type != null) {
                $program_types = $program_type[0]->program_type;
            }
        } else {

            $p3 = "";
        }

        if ($program4 != null) {

            $p4 = $program4[0]->program_name;
            $program_type = DB::select("select program_id,program_type from programs
            where  program_id='" . $program4[0]->program_id . "'");
            if ($program_type != null) {
                $program_types = $program_type[0]->program_type;
            }
        } else {

            $p4 = "";
        }

        if ($program5 != null) {

            $p5 = $program5[0]->program_name;
            $program_type = DB::select("select program_id,program_type from programs
            where program_id='" . $program5[0]->program_id . "'");
            if ($program_type != null) {
                $program_types = $program_type[0]->program_type;
            }
        } else {

            $p5 = "";
        }
        // dd($program_type);
        //dd($data->student_email);
        $faculty = DB::select("select * from faculties where faculty_id='" . $data->faculty_id . "'");
        // dd($faculty[0]->faculty_id);
        $project1 = DB::select("  select * from projects where project_id = '" . $data->project_id . "'");
        // dd($project1);
        $f_id = intval($faculty[0]->faculty_id);
        // dd($f_id);
        $p_id = intval($project1[0]->project_id);
        // dd($p_id);
        // dd($program_type[0]->program_type);
        $test_time_date = DB::select("select TEST_DATE,TEST_TIME,TEST_VENUE,TEST_CENTER from test_date_and_timings
         where faculty_id = '" . $f_id . "' and project_id = '" . $p_id . "'
        and program_type = '" . $program_type_1[0]->program_type . "' ");
        //    dd($test_time_date->test_date);
        // dd($test_time_date);
        $time = "";
        $dateed = "";
        $venue = "";
        foreach ($test_time_date as $test_time_dates) {
            if ($test_time_dates->test_time != null && $test_time_dates->test_date != null) {
                $time = $test_time_dates->test_time;
                $dateed = $test_time_dates->test_date;
                $venue = $test_time_date[0]->test_venue;
            } else {
                $time = "";
                $dateed = "";
                $venue = "";
            }
        }

        //    dd($time,$dateed);
        //    dd(date('Y-m-d',strtotime($dateed)));
        $voucher_detail = DB::select("select *
   from STUDENT_BANK_VOUCHER_DETAIL

 where student_email='" . $data->student_email . "'");
        //        dd($voucher_detail);
        $voucher = "";
        if ($voucher_detail != null) {
            if ($voucher_detail[0]->status == null) {
                $voucher = "";
            } else {
                $voucher = $voucher_detail[0]->status;
            }
        }

        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Admit Card');
        PDF::SetSubject('Admit Card');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');
        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);
        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set font

        //        PDF::startPageGroup();

        PDF::AddPage();

        $logo = url("/public/assets/images/favicon.png");



        PDF::Image($logo, 6, 2, 25, 25, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);



        PDF::Image('@' . $std_pic, 186, 7, 21, 27, '', '', '', false, 300, '', false, false, 0, false, false, false);







        // get the current page break margin



        $bMargin = PDF::getBreakMargin();



        $dates = date('Y-m-d', time());



        //        dd(date('Y-m-d', strtotime('+7 days)));



        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(true, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::SetFont('helvetica', 'B', 16);
        PDF::Text(30, 5, "Hamdard  University");
        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(30, 12, '' . $project1[0]->project);

        PDF::SetFont('helvetica', 'R', 10);

        PDF::Text(30, 17, '' . $faculty[0]->faculty);
        PDF::SetFont('helvetica', 'B', 12);

        PDF::Text(5, 27, 'Admission Entrance Test, Admit Card ' . $data->offer_type);

        $designation = '<hr>';
        PDF::writeHTMLCell(205, 60, 5, 34, $designation, 0, 0, 0, true, '12', true);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(150, 34, "Voucher Payment Status: : ");
        PDF::Text(185, 34, '' . $voucher);
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(9, 40, "Applicant ID: ");
        PDF::Text(32, 40, '' . $data->inquiry_id);
        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 47, "Name: ");

        PDF::Text(27, 47, '' . $data->student_name);


        // $designation3 = '<hr>';



        // PDF::writeHTMLCell(65, 60, 27, 45.5, $designation3, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 54, "NIC No: ");



        PDF::Text(27, 54, '' . $data->student_nic);



        $designation4 = '<hr>';



        PDF::writeHTMLCell(65, 60, 27, 52, $designation4, 0, 0, 0, true, '12', true);
        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(9, 60, "Cell #: ");
        PDF::Text(27, 60, '' . $data->student_cell_no);
        $designation5 = '<hr>';
        PDF::writeHTMLCell(65, 60, 27, 58.5, $designation5, 0, 0, 0, true, '12', true);
        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(9, 66, "Gender: ");
        PDF::Text(27, 66, '' . $data->gender);
        $designation6 = '<hr>';
        PDF::writeHTMLCell(65, 60, 27, 64.5, $designation6, 0, 0, 0, true, '12', true);
        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 73, "Address: ");



        PDF::Text(27, 73, '' . $address);



        $designation7 = '<hr>';



        PDF::writeHTMLCell(65, 60, 27, 70.5, $designation7, 0, 0, 0, true, '12', true);



        $designation9 = '<hr>';



        PDF::writeHTMLCell(178, 60, 27, 77, $designation9, 0, 0, 0, true, '12', true);

        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 47, "FName: ");



        PDF::Text(140, 47, '' . $data->father_name);

        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 54, "Date of Birth: ");



        PDF::Text(140, 54, '' . $data->dob);



        $designation4 = '<hr>';



        PDF::writeHTMLCell(65, 60, 140, 52, $designation4, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 60, "Email: ");



        PDF::Text(140, 60, '' . $data->student_email);



        $designation5 = '<hr>';



        PDF::writeHTMLCell(65, 60, 140, 58.5, $designation5, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 66, "Test Center: ");



        PDF::Text(140, 66, '' . $data->test_center);



        $designation6 = '<hr>';



        PDF::writeHTMLCell(65, 60, 140, 64.5, $designation6, 0, 0, 0, true, '12', true);







        //        PDF::SetFont('helvetica', 'R', 10);

        //

        //        PDF::Text(9, 73, "Address: ");

        //

        //        PDF::Text(27, 73, '' . $data->current_address);



        $designation7 = '<hr>';



        PDF::writeHTMLCell(65, 60, 140, 70.5, $designation7, 0, 0, 0, true, '12', true);





        PDF::SetFont('helvetica', 'B', 11);



        PDF::Text(86, 80, "Program Preferences ");



        //        PDF::Text(32, 40, '' . $data->inquiry_id);



        $designation = '';

        $designationN = '';



        $designation = '<table border="0" cellpadding="3" style="border-collapse: collapse;">



          <tr style="font-size: 12px;background-color: #ECEFF1;">

         <td style="border: 1px solid black;width: 145px;"><strong>Preference</strong></td>

          <td style="border: 1px solid black;width:535px;height: 30px;"><strong>Program</strong></td>







          </tr>';









        $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;height: 25px;" >  1 </td>

                            <td style="border: 1px solid black;height: 25px;">' . $program1[0]->program_name . '</td>



                        </tr>';;



        $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;height: 25px;" >  2 </td>

                            <td style="border: 1px solid black;height: 25px;">' . $p2 . '</td>



                        </tr>';;



        $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;height: 25px;" >  3 </td>

                            <td style="border: 1px solid black;height: 25px;">' . $p3 . '</td>



                        </tr>';;



        $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;height: 25px;" >  4 </td>

                            <td style="border: 1px solid black;height: 25px;">' . $p4 . '</td>



                        </tr>';;



        $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;height: 25px;" >  5 </td>

                            <td style="border: 1px solid black;height: 25px;">' . $p5 . '</td>



                        </tr>';;

        $designation .= '</table>';

        PDF::writeHTMLCell(220, 200, 10, 85, $designation, 0, 0, 0, true, '', true);



        PDF::SetFont('helvetica', 'B', 11);



        PDF::Text(86, 130, "Education Details ");



        $designation = '';

        $designationN = '';



        $designation = '<table border="0" cellpadding="3" style="border-collapse: collapse;">



          <tr style="font-size: 12px;background-color: #ECEFF1;">

          <td style="border: 1px solid black;width:90px;height: 30px;"><strong>Academic Qualification</strong></td>

              <td style="border: 1px solid black;width:145px;height: 30px;"><strong>Subject Name</strong></td>

          <td style="border: 1px solid black;width:70px;height: 30px;"><strong>Total Marks</strong></td>

          <td style="border: 1px solid black;width:70px;height: 30px;"><strong>Obtained Marks</strong></td>

          <td style="border: 1px solid black;width:70px;height: 30px;"><strong>Percent Marks</strong></td>

          <td style="border: 1px solid black;width:70px;height: 30px;"><strong>Marks CGPA</strong></td>

          <td style="border: 1px solid black;width:163px;height: 30px;"><strong>Result Status</strong></td>







          </tr>';







        $i = 0;

        $test = 0;

        //        foreach ($genrate_voucher as $od) {

        //            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");



        foreach ($inquiry_data as $ot) {

            //dd($ot);

            //                $test += $od->amount;

            $qualif = DB::select("

         select qualification,qualification_id

        from emp_qualification

         where qualification_id='" . $ot->qualification_id . "' ");

            $subject = DB::select("select sub_name,sub_id

        from emp_qualification_subject

        where sub_id='" . $ot->sub_id . "'");

            $designation .= '<tr style="font-size: 10px;" >

                            <td style="border: 1px solid black;">' . $qualif[0]->qualification . '</td>

                            <td style="border: 1px solid black;">' . $subject[0]->sub_name . '</td>

                            <td style="border: 1px solid black;">' . $ot->total_marks . '</td>

                            <td style="border: 1px solid black;">' . $ot->obtained_marks . '</td>

                            <td style="border: 1px solid black;"></td>

                            <td style="border: 1px solid black;">' . $ot->cgpa . '</td>

                            <td style="border: 1px solid black;">' . $ot->result_status . '</td>



                        </tr>';;

            $i++;





            //            }

        }



        $designation .= '</table>';

        PDF::writeHTMLCell(50, 200, 10, 135, $designation, 0, 0, 0, true, '', true);

        PDF::SetFont('helvetica', 'B', 11);



        PDF::Text(75, 170, "Test / Interview Date & Timings ");



        $designation = '';

        $designationN = '';



        $designation = '<table border="0" cellpadding="3" style="border-collapse: collapse;">



          <tr style="font-size: 12px;background-color: #ECEFF1;">

          <td style="border: 1px solid black;width:120px;height:10px;"><strong>Date</strong></td>

          <td style="border: 1px solid black;width:120px;height:10px;"><strong>Time</strong></td>

          <td style="border: 1px solid black;width:440px;height:10px;"><strong>Venue</strong></td>







          </tr>';







        $i = 0;

        $test = 0;

        //        foreach ($genrate_voucher as $od) {

        //            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");



        //        foreach ($inquiry_data as $ot) {

        //dd($ot);

        //                $test += $od->amount;



        $designation .= '<tr style="font-size: 10px;" >



                            <td style="border: 1px solid black;height: 25px;">' . date('d-M-Y',strtotime($dateed)) . '</td>

                            <td style="border: 1px solid black;height: 25px;">' . $time . '</td>

                            <td style="border: 1px solid black;height: 25px;">' . $venue . '</td>



                        </tr>';;

        $designation .= '<tr style="font-size: 10px;background-color: #ECEFF1" >



                            <td style="border: 1px solid black;width: 680px;">Note

                            <br>1- Please bring your Admit Card and CNIC/B-Form at the time of admission test, failing which you will not be allowed to appear in

 admission test.

                            <br> 2- Original academic documents are required at the time of interview

                            </td>





                        </tr>';;

        $i++;





        //            }

        //        }



        $designation .= '</table>';

        PDF::writeHTMLCell(50, 200, 10, 176, $designation, 0, 0, 0, true, '', true);





        $designation6 = '<hr>';



        PDF::writeHTMLCell(65, 60, 140, 210, $designation6, 0, 0, 0, true, '12', true);

        PDF::SetFont('helvetica', 'B', 10);



        PDF::Text(156, 210, "Incharge Admissions");



        //        PDF::Text(140, 66, '' . $data->test_center);

        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(100, 215, "This is a computer generated document. No signature is required");

        $style7 = array('width' => 0.5, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));

        PDF::line(10, 223, 205, 223, $style7);





        PDF::SetFont('helvetica', 'R', 8);



        PDF::Text(150, 224, "Voucher Payment Status: : ");



        PDF::Text(185, 224, '' . $voucher);

        PDF::SetFont('helvetica', 'B', 10);



        PDF::Text(86, 224, "For office use only ");







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 229, "Applicant ID: ");



        PDF::Text(33, 229, '' . $data->inquiry_id);



        // $designation = '<hr>';



        // PDF::writeHTMLCell(205, 60, 5, 34, $designation, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 234, "Name: ");



        PDF::Text(33, 234, '' . $data->student_name);



        // $designation3 = '<hr>';



        // PDF::writeHTMLCell(65, 60, 27, 45.5, $designation3, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 239, "Father Name: ");



        PDF::Text(33, 239, '' . $data->father_name);



        // $designation4 = '<hr>';



        // PDF::writeHTMLCell(65, 60, 27, 52, $designation4, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(9, 244, "Student Emai: ");



        PDF::Text(33, 244, '' . $data->student_email);



        // $designation5 = '<hr>';



        // PDF::writeHTMLCell(65, 60, 27, 58.5, $designation5, 0, 0, 0, true, '12', true);







        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 229, "Campus: ");



        PDF::Text(140, 229, '' . $project1[0]->project);



        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 234, "Faculty: ");



        PDF::Text(140, 234, '' . $faculty[0]->faculty);





        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 239, "Program: ");



        PDF::Text(140, 239, '' . $program1[0]->program_name);



        PDF::SetFont('helvetica', 'R', 10);



        PDF::Text(115, 244, "Test Center: ");



        PDF::Text(140, 244, '' . $data->test_center);



        // $designation6 = '<hr>';



        // PDF::writeHTMLCell(65, 60, 27, 64.5, $designation6, 0, 0, 0, true, '12', true);





        PDF::Output('College Student.pdf', 'I');
    }


    public function updateApplicantPassword(Request $request)
    {
        //        dd($request);
        $Student_email = DB::select("select student_email from admission_inquiry WHERE inquiry_id='" . $request->inquiry_id . "' ");
        //        dd($Student_email);
        //        dd($Student_email[0]->student_email);
        $std = $Student_email[0]->student_email;
        $NewPassword = $request->new_password;
        $RetypeNewPassword = $request->retype_password;
        if ($NewPassword !== null && $RetypeNewPassword !== null) {
            if ($NewPassword === $RetypeNewPassword) {
                DB::table('admission_inquiry')
                    ->where(DB::raw('LOWER(student_email)'), strtolower($std))
                    ->update([
                        'password' => DB::raw("custom_hash('$std', '$NewPassword')")
                    ]);
            } else {
                return redirect()->back()->with('errors', 'Password does not match');
            }
        }
        return redirect()->back()->with('success', 'Successfuly Updated Password ');
    }
    public function admissionFollowUp(Request $request)
    {
        //        dd($request);
        // Assuming you have the necessary models and their relationships defined
        $empId = $request->session()->get('userinfo');
        $faculty = DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from table(populate_faculties('" . $empId->emp_id . "')))
        order by faculty
        ");
        $searchTerm = "";
        if (isset($request->submitbtn)) {
            $searchTerm = $request->input('query');
            $query = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, to_char(last_updated, 'DD-FMMonth-YYYY') as last_updated, student_province, permanent_address, 'Print' as Print")
                ->from('admission_inquiry as a')
                ->whereIn('project_id', function ($query) use ($empId) {
                    $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
                })
                ->whereIn('faculty_id', function ($query) use ($empId) {
                    $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
                })
                ->where(function ($query) use ($searchTerm) {
                    $query->where('program_id', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('faculty_id', 'LIKE', '%' . $searchTerm . '%')
                        ->orWhere('inquiry_id', 'LIKE', '%' . $searchTerm . '%');
                })
                ->orderBy('inquiry_date', 'desc')
                ->orderBy('inquiry_id', 'desc')
                ->paginate(20);

            //dd($query);
        } else {
            $query = AdmissionInquiry::selectRaw("to_char(inquiry_date, 'DD-FMMonth-YYYY') as inquiry_date, student_name, father_name, student_cell_no, student_email, LAT, inquiry_id as Applicant_id, verification_code, student_nic,
        (select project_short_name from projects where project_id = a.project_id) as Project,
        (select faculty_short_name from faculties where faculty_id = a.faculty_id) as Faculty,
        (select program_short_name from programs where program_id = a.program_id) as Program,
        case
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Posted') >= 1 then 'Paid Voucher'
            when (select count(*) from student_Bank_voucher_Detail where student_email = a.student_email and status = 'Pending') >= 1 then 'Unpaid Voucher'
            else 'No Voucher'
        end as Status,
        test_center, test_time, offer_type, to_char(last_updated, 'DD-FMMonth-YYYY') as last_updated, student_province, permanent_address, 'Print' as Print")
                ->from('admission_inquiry as a')
                ->whereIn('project_id', function ($query) use ($empId) {
                    $query->select('project_id')->fromRaw("table(populate_projects('$empId->emp_id'))");
                })
                ->whereIn('faculty_id', function ($query) use ($empId) {
                    $query->select('faculty_id')->fromRaw("table(populate_faculties('$empId->emp_id'))");
                })
                //        ->orderByRaw("inquiry_date desc, inquiry_id desc")
                //            ->where('inquiry_id', 'LIKE', '%' . $searchTerm . '%')
                ->orderby('inquiry_id', 'desc')
                ->paginate(20);
        }


        // Access the query results and pagination information
        $results = $query->items();
        $pagination = $query->links();
        //    dd($query);
        return view('academia.onlineadmission.admission_follow_up', compact(
            'query',
            'searchTerm',
            'faculty'
        ));
    }
    public function storeFollowUp(Request  $request)
    {
        //        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            // dd($s_dob);

            $academic_details = AdmissionInquiryFollowup::create(
                [
                    'inquiry_id' => $request->inquiry_id,
                    'followup_date' => $value['follow_up_date'],
                    'followup_remarks' => $value['follow_remarks'],
                    'counselor' => $value['counselor'],
                ]
            );
        }
        return redirect()->back()->with('success', 'Successfuly Added New Follow-Up ');
    }
    public function storeApplicantQualification(Request $request)
    {
        //        dd($request);
        $Student_email = DB::select("select student_email from admission_inquiry WHERE inquiry_id='" . $request->inquiry_id . "' ");
        //        dd($Student_email[0]->student_email);
        $std = $Student_email[0]->student_email;
        foreach ($request['student_detail'] as $key => $value) {
            // dd($s_dob);

            $academic_details = InquiryAcademicDetail::create(
                [
                    'student_email' => $std,
                    'qualification_id' => $value['qualifications'],
                    'sub_id' => $value['subject'],
                    'obtained_marks' => $value['obtained_marks'],
                    'total_marks' => $value['total_marks'],
                    'cgpa' => $value['cgpa'],
                    'board_university' => $value['board'],
                    'passing_year' => $value['passing_year'],
                    'result_status' => $value['status'],
                ]
            );
        }
        return redirect()->back()->with('success', 'Successfuly Added Qualification ');
    }
    public function updateApplicantQualification(Request $request)
    {
        //        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            // dd($s_dob);

            $academic_details = InquiryAcademicDetail::create(
                [
                    'student_email' => $request->student_email,
                    'qualification_id' => $value['qualifications'],
                    'sub_id' => $value['subject'],
                    'obtained_marks' => $value['obtained_marks'],
                    'total_marks' => $value['total_marks'],
                    'cgpa' => $value['cgpa'],
                    'board_university' => $value['board'],
                    'passing_year' => $value['passing_year'],
                    'result_status' => $value['status'],
                ]
            );
        }
        return redirect()->back()->with('success', 'Successfuly Updated Qualification ');
    }
    public function updateApplicantProgramPrefrences(Request $request)
    {
        // dd($request);

        AdmissionInquiry::where('student_email', $request->student_email) // Assuming $id is the ID of the record you want to update
            ->update([
                // 'student_email' => $request->student_email,
                'project_id' => $request->project_id,
                'faculty_id' => $request->faculty_id,
                'program_id' => $request->program_id,
                'program_id2' => $request->program_id2,
                'program_id3' => $request->program_id3,
                'program_id4' => $request->program_id4,
                'program_id5' => $request->program_id5,
            ]);

        return redirect()->back()->with('success', 'Successfuly Updated Program Preferences');
    }
    public function updateApplicantGeneralInfo(Request $request)
    {
        //    dd($request);
        // dd($request->pic);
        // $file = $request->pic;
        if ($request->has('pic')) {
            $file =  request()->file('pic');
            // dd($file);

            $fileSize = $file->getSize();
            // dd($fileSize);
            if ($fileSize > 16384) {
                return back()->with('errors', 'The image size should be no more than 16KB.');
            }
            $fileContent = file_get_contents($file->getRealPath());
            // $check_img_exist=DB::table('admission_inquiry')->where('inquiry_id',$request->inquiry_id)->first();
            $hexContent = bin2hex($fileContent);
        } else {
            $hexContent = null;
        }

        // dd($hexContent);
        // if (isset($check_img_exist)) {

        //     if($request->hasfile('pic'))
        //     {
        //         try {
        //             $data=DB::table('admission_inquiry')->where('inquiry_id',$request->inquiry_id)->update(
        //                 [
        //                     'pic' => $hexContent
        //                 ]);
        //         } catch (\Illuminate\Database\QueryException $e) {
        //             dd($e->getMessage());
        //         }
        //     }
        //     } else {
        //     if($request->hasfile('pic'))
        //     {

        //     try {
        //     $data=DB::table('admission_inquiry')->insert(
        //         [
        //             'student_id' => $input['student_id'],
        //             'pic' => $hexContent
        //          ]);
        //     } catch (\Illuminate\Database\QueryException $e) {
        //         dd($e->getMessage());
        //     }

        //     }
        // }
        $today_date =  Carbon::now();
        //        date('d-M-y');
        //    dd($today_date);

        AdmissionInquiry::where('inquiry_id', $request->inquiry_id) // Assuming $id is the ID of the record you want to update
            ->update([
                'student_name' => $request->student_name,
                'father_name' => $request->father_name,
                'student_email' => $request->student_email,
                'student_nic' => $request->student_nic,
                'dob' => $request->dob,
                'student_cell_no' => $request->student_cell_no,
                'student_email' => $request->student_email,
                // 'inquiry_id' => $request->inquiry_id,
                'test_center' => $request->test_center,
                'test_time' => $request->test_time,
                'lat' => $request->lat,
                'offer_type' => $request->offer_type,
                'gender' => $request->gender,
                'how_did_you_haus' => $request->how_did_you_haus,
                'student_province' => $request->student_province,
                'current_address' => $request->current_address,
                'pic' => $hexContent,
                'last_updated' => $today_date,
            ]);

        return redirect()->back()->with('success', 'Successfuly Updated General Information');
    }
    public function admission_statistics_view(Request $request)
    {
        //        dd($request);
        $student_id = "";
        $data = "";
        //        $std_id="";
        $student_id = "";
        $offer_type1 = [];
        $offer_type = DB::select("select distinct offer_type,offer_type as offer_type_display
        from Admission_inquiry
        where offer_type is not null");
        $time_wise = [];
        $faculty_wise = [];
        $degree_wise = [];
        $campus_wise = [];
        $hear_about = [];
        $day_wise = [];
        $follow_up = [];
        $project = [];
        $pending_vouchers = [];
        return view('academia.onlineadmission.online_admission_statistics', compact(
            'student_id',
            'data',
            'offer_type1',
            'offer_type',
            'pending_vouchers',
            'day_wise',
            'time_wise',
            'follow_up',
            'faculty_wise',
            'hear_about',
            'project',
            'degree_wise',
            'campus_wise'
        ));
    }
    public function getByOfferNo(Request $request)
    {
        //  dd($request);

        $project = DB::select("select * from projects");
        //        dd($faculty);
        $emp = $request->session()->get('userinfo');
        $emp_id = $emp->emp_id;
        //        dd($emp);
        $offer_type1 = $request->input('offer_type');
        //        dd($offer_type1);
        $offer_type = DB::select("select distinct offer_type,offer_type as offer_type_display
        from Admission_inquiry
        where offer_type is not null");
        $pending_vouchers = DB::select("
        select a.student_name,a.father_name,a.student_cell_no,a.student_email,a.inquiry_id as Applicant_id,a.voucher_status,b.voucher_no as Voucher_No
        from admission_inquiry_view a, student_bank_voucher_detail b
        where voucher_status='Unpaid Voucher'
        and a.offer_type='" . $offer_type1 . "' and a.student_email=b.student_email
        and a.project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and a.faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))");
        //        dd($pending_vouchers);

        //        dd($time_wise);
        $project = [];

        //        dd($project);
        $project = DB::select("SELECT DISTINCT project_id FROM admission_inquiry_view
        WHERE offer_type = '" . $offer_type1 . "'");
        //dd($project);
        $follow_up = DB::select("select
        voucher_status,
        sum(Total_Applicants) Total_Applicants,
        sum(Followup_Applicants) Followup_Applicants,
        nvl(sum(Total_Applicants),0)-nvl(sum(Followup_Applicants),0) as Difference
        from followup_statistics
        where offer_type='" . $offer_type1 . "'
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
        group by voucher_status
        order by voucher_Status");
        //        dd($follow_up);
        $day_wise = DB::select("select
        to_char(inquiry_date,'DD-FMMonth-YYYY') as inquiry_date,
        to_Char(inquiry_date,'Day') as Day,
        count(*) as Total,
        count(decode(voucher_status,'Paid Voucher',1)) as Paid,
        round(count(decode(voucher_status,'Paid Voucher',1))/count(*) * 100)||'%' as Per,
        count(*) - count(decode(voucher_status,'Paid Voucher',1)) as UnPaid
        from admission_inquiry_view a
        where offer_type='" . $offer_type1 . "'
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
        group by inquiry_date
        order by inquiry_Date desc ");
        //        dd($day_wise);
        $hear_about = DB::select("select
        HOW_DID_YOU_HAUS,
        count(*) as Total
        from admission_inquiry a
        where offer_type='" . $offer_type1 . "'
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
        group by HOW_DID_YOU_HAUS
        order by 2 desc ");
        //        dd($hear_about);
        $campus_wise = DB::select("select
        (select project from projects where project_id=a.project_id) as Project,
        count(decode(test_Center,'Karachi',1)) Karachi,
        count(decode(test_Center,'Islamabad',1)) Islamabad,
        count(decode(test_Center,'Lahore',1)) Lahore,
        count(decode(test_Center,null,1)) No_Center,
        count(*) as Total,
        (select count(*) from students_enrollment_Report
         where class_code_id in (select class_code_id from main_class_codes
                                        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
                                        )
         and status='Active' and project_id=a.project_id
        ) Admitted,
        count(decode(voucher_status,'Paid Voucher',1)) as Paid,
        round(count(decode(voucher_status,'Paid Voucher',1))/count(*) * 100)||'%' as Per,
        count(*) - count(decode(voucher_status,'Paid Voucher',1)) as UnPaid
        from admission_inquiry_view a
        where offer_type='" . $offer_type1 . "'
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
        group by project_id
        order by project_id");
            //    dd($campus_wise);
        $degree_wise = DB::select("select
        program_id,project_id,'" . $offer_type1 . "' as offer_type,
        (select distinct(project) from projects where project_id=a.project_id) as Project,
        (select distinct(faculty_short_name) from faculties where faculty_id=a.faculty_id) as Faculty,
        --(select program_short_name from programs where program_id=a.program_id) as Program,
        (select program_name from programs where program_id=a.program_id) as Program,
        count(decode(test_Center,'Karachi',1)) Karachi,
        count(decode(test_Center,'Islamabad',1)) Islamabad,
        count(decode(test_Center,'Lahore',1)) Lahore,
        count(decode(test_Center,null,1)) No_Center,
        count(*) as Total,
        (select count(*) from students_enrollment_Report
         where class_code_id in (select class_code_id from main_class_codes
                                        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
                                        )
         and project_id=a.project_id and faculty_id=a.faculty_id and program_id=a.program_id and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type1 . "')
        ) Admitted,
        count(decode(voucher_status,'Paid Voucher',1)) as Paid,
        round(count(decode(voucher_status,'Paid Voucher',1))/count(*) * 100)||'%' as Per,
        count(*) - count(decode(voucher_status,'Paid Voucher',1)) as UnPaid
        from admission_inquiry_view a
        where offer_type='" . $offer_type1 . "'
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
        group by project_id,faculty_id,program_id
        order by project_id,faculty_id,program_id");
        //        dd($degree_wise);
        $faculty = DB::select("SELECT DISTINCT faculty_id FROM admission_inquiry_view
        WHERE offer_type = '" . $offer_type1 . "'");
        //        dd($faculty);
        $faculty_wise = DB::table('admission_inquiry_view as a')
            ->select(
                DB::raw("(SELECT project FROM projects WHERE project_id = a.project_id) AS Project"),
                DB::raw("(SELECT faculty FROM faculties WHERE faculty_id = a.faculty_id) AS Faculty"),
                DB::raw("COUNT(CASE WHEN test_Center = 'Karachi' THEN 1 END) AS Karachi"),
                DB::raw("COUNT(CASE WHEN test_Center = 'Islamabad' THEN 1 END) AS Islamabad"),
                DB::raw("COUNT(CASE WHEN test_Center = 'Lahore' THEN 1 END) AS Lahore"),
                DB::raw("COUNT(CASE WHEN test_Center IS NULL THEN 1 END) AS No_Center"),
                DB::raw("COUNT(*) AS Total"),
                DB::raw("(SELECT COUNT(*) FROM students_enrollment_report WHERE class_code_id IN (SELECT class_code_id FROM main_class_codes WHERE sessions = SUBSTR('" . $offer_type1 . "', 1, LENGTH('" . $offer_type1 . "') - 5) AND year = SUBSTR('" . $offer_type1 . "', -4)) AND project_id = a.project_id AND faculty_id = a.faculty_id AND status = 'Active') AS Admitted"),
                DB::raw("COUNT(CASE WHEN voucher_status = 'Paid Voucher' THEN 1 END) AS Paid"),
                DB::raw("CONCAT(ROUND(COUNT(CASE WHEN voucher_status = 'Paid Voucher' THEN 1 END) / COUNT(*) * 100), '%') AS Per"),
                DB::raw("COUNT(*) - COUNT(CASE WHEN voucher_status = 'Paid Voucher' THEN 1 END) AS UnPaid")
            )
            ->where('offer_type', $offer_type1)

            ->whereIn('project_id', function ($query) use ($emp) {
                $query->select('project_id')->fromRaw("TABLE(populate_projects('" . $emp->emp_id . "'))");
            })
            ->whereIn('faculty_id', function ($query) use ($emp) {
                $query->select('faculty_id')->fromRaw("TABLE(populate_faculties('" . $emp->emp_id . "'))");
            })
            ->groupBy('project_id', 'faculty_id')
            ->orderBy('project_id')
            ->orderBy('faculty_id')
            ->get();

            //    dd($faculty_wise);
        $time_wise = DB::select("select
            project_id,
            (select project from projects where project_id=a.project_id) as Campus,
            faculty_id,
            (select faculty from faculties where faculty_id=a.faculty_id) as Faculty,
            (select max(test_Date) from test_date_and_timings where project_id=a.project_id and faculty_id=a.faculty_id and test_center=a.test_Center) as Test_Date,
            test_time,
            test_center,
            count(*) as Total
            from admission_inquiry_view a
            where voucher_status='Paid Voucher'
            and offer_type='" . $offer_type1 . "'
            and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
            and faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "')))
            group by project_id,faculty_id,test_time,test_center
            order by project_id,faculty_id,test_center,test_time");
        return view('academia.onlineadmission.online_admission_statistics', compact(
            'offer_type',
            'offer_type1',
            'pending_vouchers',
            'day_wise',
            'time_wise',
            'follow_up',
            'faculty_wise',
            'hear_about',
            'project',
            'degree_wise',
            'faculty',
            'campus_wise',
            'emp_id'
        ));
    }
    public function studentsAgainstProgramId(Request $request)
    {
        //        dd($request);
        //        dd($request);
        $admitted = $request->admitted;
        $project_id = $request->project_id;
        $offer_type = $request->offer_type;
        $program_id = $request->program_id;
        $add = '';


        //dd($admitted,$project_id,$offer_type,$program_id);

        $obe_detail_list = DB::select("select student_id,student_name,student_cell_no,father_name,class_code_id,class_code,program_short_name,

(select sum(cr) from student_ledger where student_id = a.student_id and SEMESTER_ID in ('1','11','0','16') ) as paid_fee

from students_enrollment_report a
where program_id='" . $program_id . "'
and class_code_id in (select class_code_id from main_class_codes
                              Where (sessions=substr('" . $offer_type . "',1,length('" . $offer_type . "')-5) and year=substr('" . $offer_type . "',-4))
                            )
and project_id='" . $project_id . "'
and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type . "')
order by student_name");
        $t_amount = 0;
        $all_cr = 0;
        $obt_mark = 0;
        $obtained_marks = 0;
        $add .= '<table border="1">';
        $add .= '<thead >
                     <tr style="color: #ffffff;background: #fb9678;font-weight: 700;padding: 1rem;">

                            <th style="padding: 1rem!important;">S.no</th>
                                                <th style="padding: 1rem!important;">Student Id</th>
                                                <th style="padding: 1rem!important;">Student Name</th>
                                                <th style="padding: 1rem!important;">Father Name</th>
                                                <th style="padding: 1rem!important;">Cell No</th>
                                                <th style="padding: 1rem!important;">Class Code Id</th>
                                                <th style="padding: 1rem!important;">Class Code</th>
                                                <th style="padding: 1rem!important;">Program</th>
                                                <th style="padding: 1rem!important;">Paid Fee</th>
                                            </tr>
                                            </thead>';

        $add .= '<tbody class="student_detail_1">';
        $paid_std = 0;
        foreach ($obe_detail_list as $key => $item) {
            $add .= '<tr>';
            $add .= '<td>' . ++$key . '</td>';
            $add .= '<td>' . $item->student_id . '</td>';
            $add .= '<td>' . $item->student_name . '</td>';
            $add .= '<td>' . $item->father_name . '</td>';
            $add .= '<td>' . $item->student_cell_no . '</td>';
            $add .= '<td>' . $item->class_code_id . '</td>';
            $add .= '<td>' . $item->class_code . '</td>';
            $add .= '<td>' . $item->program_short_name . '</td>';
            $add .= '<td>' . number_format($item->paid_fee) . '</td>';

            if (!empty($item->paid_fee)) {
                $paid_std += 1;
            }

            $add .= '</tr>';
        }
        $add .= '</tbody>';
        $add .= '</table >';

        echo $add;
        exit;

        //dd($paid_std);
        //            foreach ($obt_mark as $obt_marks) {
        //                $obtained_marks += $obt_marks;



        //            }

        return response()->json([

            'obe_detail_list' => $add,
            'paid_std' => $paid_std

        ]);
    }
    public function studentsAgainstProgramIdPaid(Request $request)
    {
        //dd($request);
        //        dd($request);
        $admitted = $request->paid;
        $project_id = $request->project_id;
        $offer_type = $request->offer_type;
        $program_id = $request->program_id;
        $add = '';
        //dd($admitted,$project_id,$offer_type,$program_id);

        $obe_detail_list = DB::select("select student_id,student_name,father_name,class_code_id,class_code,program_short_name,

(select sum(cr) from DR_CR_TRANSACTIONS where student_id = a.student_id and SEMESTER_ID in ('1','11','0','16')) as paid_fee

from students_enrollment_report a
where program_id='" . $program_id . "'
and class_code_id in (select class_code_id from main_class_codes
                              Where (sessions=substr('" . $offer_type . "',1,length('" . $offer_type . "')-5) and year=substr('" . $offer_type . "',-4))
                            )
and project_id='" . $project_id . "'
and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type . "')
order by student_name");
        //        dd($obe_detail_list);
        //        $total_paid = \Illuminate\Support\Facades\DB::select("
        //select student_id,student_name,father_name,project,faculty_id,program_id,admission_date,
        //class_offer_type,status,
        //(select sum(dr) from student_ledger where student_id=a.student_id) as dr,
        //(select sum(cr) from student_ledger where student_id=a.student_id) as cr
        //from students_enrollment_report a
        //where
        //project_id = '$val->project_id' and program_id = '$val->program_id' and
        //--admission_date >= '01-Jul-23' and
        //class_offer_type='Fall2023' and (select sum(cr) from student_ledger where student_id=a.student_id)!=0;
        //")
        $t_amount = 0;
        $all_cr = 0;
        $obt_mark = 0;
        $obtained_marks = 0;
        $add .= '<table border="1" >';
        $add .= '<thead >
                     <tr style="color: #ffffff;background: #fb9678;font-weight: 700;padding: 1rem;">


                                                <th style="padding: 1rem!important;">S.no</th>
                                                <th style="padding: 1rem!important;">Student Id</th>
                                                <th style="padding: 1rem!important;">Student Name</th>
                                                <th style="padding: 1rem!important;">Father Name</th>
                                                <th style="padding: 1rem!important;">Class Code Id</th>
                                                <th style="padding: 1rem!important;">Class Code</th>
                                                <th style="padding: 1rem!important;">Program</th>
                                                <th style="padding: 1rem!important;">Paid Fee</th>
                                            </tr>
                                            </thead>';

        $add .= '<tbody>';
        foreach ($obe_detail_list as $key => $item) {
            $add .= '<tr>';
            $add .= '<td>' . ++$key . '</td>';
            $add .= '<td>' . $item->student_id . '</td>';
            $add .= '<td>' . $item->student_name . '</td>';
            $add .= '<td>' . $item->father_name . '</td>';
            $add .= '<td>' . $item->class_code_id . '</td>';
            $add .= '<td>' . $item->class_code . '</td>';
            $add .= '<td>' . $item->program_short_name . '</td>';
            $add .= '<td>' . $item->paid_fee . '</td>';
            $add .= '</tr>';
        }
        $add .= '</tbody>';
        $add .= '</table>';


        //            foreach ($obt_mark as $obt_marks) {
        //                $obtained_marks += $obt_marks;



        //            }

        return response()->json([

            'obe_detail_list' => $add

        ]);
    }

    public function studentsAgainstProgramIdPaid_faculty(Request $request)
    {
        //dd($request);
        //        dd($request);
        $project_id = $request->project_id;
        $offer_type = $request->offer_type;
        $faculty_id = $request->faculty_id;
        $add = '';
        //dd($admitted,$project_id,$offer_type,$program_id);

        $obe_detail_list = DB::select("select student_id,student_name,student_cell_no,father_name,class_code_id,class_code,program_short_name,

(select sum(cr) from student_ledger where student_id = a.student_id) as paid_fee,
(select sum(cr) from student_transport_ledger where student_id = a.student_id) as transport_fee,
(select sum(cr) from student_hostel_ledger where student_id = a.student_id) as hostel_fee

from students_enrollment_report a
where faculty_id='" . $faculty_id . "'
and class_code_id in (select class_code_id from main_class_codes
                              Where (sessions=substr('" . $offer_type . "',1,length('" . $offer_type . "')-5) and year=substr('" . $offer_type . "',-4))
                            )
and project_id='" . $project_id . "'
and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type . "')
ORDER BY
        paid_fee DESC,
        program_id ASC");
        //        dd($obe_detail_list);
        //        $total_paid = \Illuminate\Support\Facades\DB::select("
        //select student_id,student_name,father_name,project,faculty_id,program_id,admission_date,
        //class_offer_type,status,
        //(select sum(dr) from student_ledger where student_id=a.student_id) as dr,
        //(select sum(cr) from student_ledger where student_id=a.student_id) as cr
        //from students_enrollment_report a
        //where
        //project_id = '$val->project_id' and program_id = '$val->program_id' and
        //--admission_date >= '01-Jul-23' and
        //class_offer_type='Fall2023' and (select sum(cr) from student_ledger where student_id=a.student_id)!=0;
        //")
        $t_amount = 0;
        $all_cr = 0;
        $obt_mark = 0;
        $obtained_marks = 0;
        $add .= '<table border="1" class="bodydatafaculty">';
        $add .= '<thead >
                     <tr style="color: #ffffff;background: #fb9678;font-weight: 700;padding: 1rem;">


                                                <th style="padding: 1rem!important;">S.no</th>
                                                <th style="padding: 1rem!important;">Student Id</th>
                                                <th style="padding: 1rem!important;">Student Name</th>
                                                <th style="padding: 1rem!important;">Father Name</th>
                                                <th style="padding: 1rem!important;">Cell No</th>
                                                <th style="padding: 1rem!important;">Class Code Id</th>
                                                <th style="padding: 1rem!important;">Class Code</th>
                                                <th style="padding: 1rem!important;">Program</th>
                                                <th style="padding: 1rem!important;">Paid Fee</th>
                                                <th style="padding: 1rem!important;">Tranport Fee</th>
                                                <th style="padding: 1rem!important;">Hostel Fee</th>
                                            </tr>
                                            </thead>';

        $add .= '<tbody>';
        foreach ($obe_detail_list as $key => $item) {
            $add .= '<tr>';
            $add .= '<td>' . ++$key . '</td>';
            $add .= '<td>' . $item->student_id . '</td>';
            $add .= '<td>' . $item->student_name . '</td>';
            $add .= '<td>' . $item->father_name . '</td>';
            $add .= '<td>' . $item->student_cell_no . '</td>';
            $add .= '<td>' . $item->class_code_id . '</td>';
            $add .= '<td>' . $item->class_code . '</td>';
            $add .= '<td>' . $item->program_short_name . '</td>';
            $add .= '<td>' . $item->paid_fee . '</td>';
            $add .= '<td>' . $item->transport_fee . '</td>';
            $add .= '<td>' . $item->hostel_fee . '</td>';
            $add .= '</tr>';
        }
        $add .= '</tbody>';
        $add .= '</table >';


        //            foreach ($obt_mark as $obt_marks) {
        //                $obtained_marks += $obt_marks;



        //            }

        return response()->json([

            'obe_detail_list' => $add

        ]);
    }

    public function studentsAgainstProgramIdPaid_project(Request $request)
    {
        //dd($request);
        //        dd($request);
        $project_id = $request->project_id;
        $offer_type = $request->offer_type;
        $faculty_id = $request->faculty_id;
        $add = '';
        //dd($admitted,$project_id,$offer_type,$program_id);

        $obe_detail_list = DB::select("select student_id,faculty,student_name,student_cell_no,father_name,class_code_id,class_code,program_short_name,

(select sum(cr) from student_ledger where student_id = a.student_id) as paid_fee,
(select sum(cr) from student_transport_ledger where student_id = a.student_id) as transport_fee,
(select sum(cr) from student_hostel_ledger where student_id = a.student_id) as hostel_fee

from students_enrollment_report a
where class_code_id in (select class_code_id from main_class_codes
                              Where (sessions=substr('" . $offer_type . "',1,length('" . $offer_type . "')-5) and year=substr('" . $offer_type . "',-4))
                            )
and project_id='" . $project_id . "'
and status='Active' and inquiry_id in (select inquiry_id from admission_inquiry where offer_type='" . $offer_type . "')
ORDER BY
faculty, paid_fee DESC");

        $t_amount = 0;
        $all_cr = 0;
        $obt_mark = 0;
        $obtained_marks = 0;
        $currentFaculty = null; // Variable to track the current faculty
        $add .= '<table border="1" class="bodydataproject" id="employee_data_project123">';
        $add .= '<thead>
                    <tr style="color: #ffffff;background: #fb9678;font-weight: 700;padding: 1rem;">
                        <th style="padding: 1rem!important;">S.no</th>
                        <th style="padding: 1rem!important;">Student Id</th>
                        <th style="padding: 1rem!important;">Student Name</th>
                        <th style="padding: 1rem!important;">Father Name</th>
                        <th style="padding: 1rem!important;">Cell No</th>
                        <th style="padding: 1rem!important;">Class Code Id</th>
                        <th style="padding: 1rem!important;">Class Code</th>
                        <th style="padding: 1rem!important;">Faculty</th>
                        <th style="padding: 1rem!important;">Program</th>
                        <th style="padding: 1rem!important;">Paid Fee</th>
                        <th style="padding: 1rem!important;">Transport Fee</th>
                        <th style="padding: 1rem!important;">Hostel Fee</th>
                    </tr>
                 </thead>';
        $add .= '<tbody>';

        foreach ($obe_detail_list as $key => $item) {
            // Check if the faculty has changed
            if ($currentFaculty !== $item->faculty) {
                $currentFaculty = $item->faculty;

                // Add a header row for the new faculty
                $add .= '<tr style="background-color: #f0f0f0; font-weight: bold;">
                            <td colspan="12">Faculty: ' . $currentFaculty . '</td>
                         </tr>';
            }

            // Add student details
            $add .= '<tr>';
            $add .= '<td>' . ++$key . '</td>';
            $add .= '<td>' . $item->student_id . '</td>';
            $add .= '<td>' . $item->student_name . '</td>';
            $add .= '<td>' . $item->father_name . '</td>';
            $add .= '<td>' . $item->student_cell_no . '</td>';
            $add .= '<td>' . $item->class_code_id . '</td>';
            $add .= '<td>' . $item->class_code . '</td>';
            $add .= '<td>' . $item->faculty . '</td>';
            $add .= '<td>' . $item->program_short_name . '</td>';
            $add .= '<td>' . number_format($item->paid_fee) . '</td>';
            $add .= '<td>' . number_format($item->transport_fee) . '</td>';
            $add .= '<td>' . number_format($item->hostel_fee) . '</td>';
            $add .= '</tr>';
        }

        $add .= '</tbody>';
        $add .= '</table>';


        //            foreach ($obt_mark as $obt_marks) {
        //                $obtained_marks += $obt_marks;



        //            }

        return response()->json([

            'obe_detail_list' => $add

        ]);
    }

    public function batchAdmissionReports(Request $request)
    {
        //        dd($request);
        $emp = $request->session()->get('userinfo');
        $emp_id = $emp->emp_id;
        $offer_type1 = $request->input('offer_type');
        $offer_type = DB::select("select distinct offer_type,offer_type as offer_type_display
        from Admission_inquiry
        where offer_type is not null");
        //        dd($offer_type);
        $project = DB::select("SELECT DISTINCT project_id FROM admission_inquiry_view
        WHERE offer_type = '" . $offer_type1 . "'");
        $batch_report_list = DB::select("select
        (select project from projects where project_id=a.project_id) as Project,
        (select faculty_id from programs where program_id=a.program_id) as faculty_id,
        (select faculty_short_name from faculties where faculty_id=(select faculty_id from programs where program_id=a.program_id)) as Faculty,
        (select program_short_name from programs where program_id=a.program_id) as Program,
        class_code,
        sessions,
        year,
        (select budgeted_Seats from main_Class_codes where class_code_id=a.class_code_id) as Budgeted_Seats,
        (select count(*) from students_enrollment_Report
         where class_code_id in (select class_code_id from main_class_codes
                                        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
                                        )
         and project_id=a.project_id and program_id=a.program_id
        ) Total,
        (select count(*) from students_enrollment_Report
         where class_code_id in (select class_code_id from main_class_codes
                                        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
                                        )
         and project_id=a.project_id and program_id=a.program_id and status='Active'
        ) Admitted,

        (select budgeted_Seats from main_Class_codes where class_code_id=a.class_code_id)
        -
        (select count(*) from students_enrollment_Report
         where class_code_id in (select class_code_id from main_class_codes
                                        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
                                        )
         and project_id=a.project_id and program_id=a.program_id and status='Active'
        ) as Difference
        from main_class_codes a
        Where (sessions=substr('" . $offer_type1 . "',1,length('" . $offer_type1 . "')-5) and year=substr('" . $offer_type1 . "',-4))
        and project_id in (select project_id from table(populate_projects('" . $emp->emp_id . "')))
        and program_id in (select program_id from programs where faculty_id in (select faculty_id from table(populate_faculties('" . $emp->emp_id . "'))))
        group by project_id,program_id,class_code,class_code_id,sessions,year
        order by project_id,faculty_id,program_id");
        //        dd($batch_report_list);
        $faculty = DB::select("SELECT DISTINCT faculty_id FROM admission_inquiry_view
        WHERE offer_type = '" . $offer_type1 . "'");
        return view('academia.onlineadmission.batches_admission_report', compact(
            'offer_type1',
            'offer_type',
            'batch_report_list',
            'project',
            'faculty',
            'emp_id',
            'offer_type1'
        ));
    }
    public function batchAdmissionReportsView()
    {
        $offer_type = DB::select("select distinct offer_type,offer_type as offer_type_display
        from Admission_inquiry
        where offer_type is not null");
        //        dd($offer_type);
        $batch_report_list = [];
        $project = [];
        return view('academia.onlineadmission.batches_admission_report', compact('offer_type', 'offer_type', 'batch_report_list', 'project'));
    }
    public function admissionWitoutPaymentView()
    {
        $offer_type = DB::select("select 'Spring'||trim(to_char(sysdate,'YYYY')) as a, 'Spring'||trim(to_char(sysdate,'YYYY')) as b from dual
        union all
        select 'Fall'||trim(to_char(sysdate,'YYYY')) as a, 'Fall'||trim(to_char(sysdate,'YYYY')) b from dual
        union all
        select 'Spring'||trim(to_char(sysdate,'YYYY')-1) as a, 'Spring'||trim(to_char(sysdate,'YYYY')-1) b from dual
        union all
        select 'Fall'||trim(to_char(sysdate,'YYYY')-1) as a, 'Fall'||trim(to_char(sysdate,'YYYY')-1) b from dual");
        //        dd($offer_type);
        $admission_without_payment = [];
        return view('academia.onlineadmission.admission_without_payment', compact('offer_type', 'admission_without_payment'));
    }
    public function admissionWitoutPayment(Request $request)
    {
        //        dd($request);
        $emp = $request->session()->get('userinfo');
        $offer_type1 = $request->input('offer_type');
        $admission_without_payment = DB::select("
select
a.student_id,student_name,father_name,student_cell_no,a.class_code,
(select project_short_name from projects where project_id=a.project_id) as Project,
(select faculty_short_name from faculties where faculty_id=a.faculty_id) as Faculty,
(select program_short_name from programs where program_id=a.program_id) as Program,
sum(dr) as Dr,Sum(Cr) as Cr,nvl(sum(dr),0)-nvl(sum(cr),0) as Balance
from students_enrollment_report a,student_ledger b
where a.student_id=b.student_id
and a.student_id in (select student_id from students_enrollment_report where class_offer_type='" . $offer_type1 . "')
---having nvl(sum(cr),0)=0
group by a.student_id,student_name,father_name,student_cell_no,a.class_code,a.project_id,a.faculty_id,a.program_id
 ");


        $offer_type = DB::select("select 'Spring'||trim(to_char(sysdate,'YYYY')) as a, 'Spring'||trim(to_char(sysdate,'YYYY')) as b from dual
        union all
        select 'Fall'||trim(to_char(sysdate,'YYYY')) as a, 'Fall'||trim(to_char(sysdate,'YYYY')) b from dual
        union all
        select 'Spring'||trim(to_char(sysdate,'YYYY')-1) as a, 'Spring'||trim(to_char(sysdate,'YYYY')-1) b from dual
        union all
        select 'Fall'||trim(to_char(sysdate,'YYYY')-1) as a, 'Fall'||trim(to_char(sysdate,'YYYY')-1) b from dual");
        //        dd($offer_type);
        //        dd($admission_without_payment);
        return view('academia.onlineadmission.admission_without_payment', compact('offer_type', 'offer_type1', 'admission_without_payment'));
    }


    public function admissionWitoutPaymentEdit(Request $request)
    {
        //        dd($request);
        $project = DB::select("select project,project_id
        from projects
        where project_id in (select project_id from admission_inquiry_programs group by project_id)
        or Project_id='1'
        order by project_id");
        return view('academia.onlineadmission.edit_admission_without_payment', compact('project'));
    }


    public function studentOfferLetter(Request $request)
    {
        $todayDate = Carbon::now();
        $applicant_id = $request->applicant_id;
        $admissioan_id = AdmissionInquiry::where('inquiry_id', $applicant_id)->get();
        $max_sno = DB::select("select max(faculty_sno) as f_sno from  admission_inquiry
                where faculty_id='" . $admissioan_id[0]->faculty_id . "'");
        $nn = '1001';
        $n_no = $max_sno[0]->f_sno;
        if ($n_no != null) {
            $s_no = $n_no + 1;
        } else {
            $s_no = $nn;
        }
        $emp_id = $request->session()->get('userinfo');
        $data = AdmissionInquiry::where('inquiry_id', $applicant_id) // Assuming $id is the ID of the record you want to update
            ->update([
                'download_date_time' => $todayDate,
                'download_status' => "Yes",
                'faculty_sno' => $s_no,
                'issued_by' => $emp_id->emp_id,
            ]);
        $appId = base64_decode($request->appId);
        $inquiry_data = DB::table('inquiry_academic_detail')
            ->where('student_email', $request->student_email)->get();
        $faculty = DB::select("select * from faculties where faculty_id='" . $admissioan_id[0]->faculty_id . "'");
        $project1 = DB::select("  select * from projects where project_id = '" . $admissioan_id[0]->project_id . "'");
        $program1 = DB::select("select * from  programs where program_id='" . $admissioan_id[0]->program_id . "'");
        $arraycontent = explode('-', $admissioan_id[0]->offer_type);
        $year = $arraycontent[1];
        $offer_t = $arraycontent[0];

        $admission_amount = DB::select("select b.offer_letter_amount,b.faculty_id
        from admission_inquiry a
        INNER JOIN programs b ON a.program_id = b.program_id
        where a.inquiry_id = '" . $applicant_id . "'");
        $fee = $admission_amount[0]->offer_letter_amount;

        if ($admission_amount != null) {
            $fees = $fee;
        } else {
            $fees = 0;
        }
        $admissionn_offer_amount = number_format($fees);
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Provisional Admission Offer Letter');
        PDF::SetSubject('Provisional Admission Offer Letter');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);


        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = url("/public/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(2, 12, "Ref: HU/" . $faculty[0]->faculty_short_name . '/' . $admissioan_id[0]->faculty_sno . '/' . $admissioan_id[0]->offer_type);




        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(182, 12, 'Dated: ' . date('d-M-y'));


        $logo = url("/public/assets/images/hu_emp_profile.jpg");
        PDF::Image($logo, 94, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 20, 60, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        PDF::SetFont('helvetica', 'B', 20);
        PDF::Text(63, 15, "HAMDARD UNIVERSITY");


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text('63%', 23, $faculty[0]->faculty);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(87, 27, 'Karachi, Pakistan');


        $style7 = array('width' => 0.4, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 32, 210, 32, $style7);


        PDF::SetFont('helvetica', 'B', 12);
        PDF::Text(60, 32, "PROVISIONAL ADMISSION OFFER LETTER");


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(2, 40, "Name:");


        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(27, 40, $admissioan_id[0]->student_name);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(2, 45, "Father Name:");


        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(27, 45, '' . $admissioan_id[0]->father_name);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(2, 50, "Student NIC#:");


        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(27, 50, '' . $admissioan_id[0]->student_nic);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(155, 40, "Application ID:");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(184, 40, '' . $admissioan_id[0]->inquiry_id);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(155, 45, "Contact Details:");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(184, 45, '' . $admissioan_id[0]->student_cell_no);


        $table = '<table style="font-size: 12px;">
                            <tr>
                                <td colspan="1"><strong>Dear ' . $admissioan_id[0]->student_name . ',</strong> </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Congratulations!</strong> We are pleased to inform, that you have been offered <strong>Provisional Admission</strong> in <strong>First Semester</strong> <br> <strong>' . $program1[0]->program_name . '</strong> for <strong>' . $admissioan_id[0]->offer_type . '</strong> Session <strong>' . $faculty[0]->faculty . ', <br> Hamdard  University, ' . $project1[0]->project . ', Karachi.</strong></td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Documents required:</strong></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <ul>
                                        <li>Copy of "Provisional Admission Offer Letter"</li>
                                        <li>Matric/O-Levels certificate & mark sheet (Original & <strong>(02)</strong> photocopies) (IBCC Attestation is mandatory)</li>
                                        <li>Intermediate/A-Levels certificates & mark sheet (Original & <strong>(02)</strong> photocopies) (IBCC Attestation mandatory)</li>
                                        <li>Recent Photographs of (Size: 1” X 1”) (with White Color Background) <strong>(02)</strong></li>
                                        <li>CNIC / B-form od applicant <strong>(02)</strong> photocopies</li>
                                        <li>Father / Guardian CNIC <strong>(02)</strong> photocopies</li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Note:</strong></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <ul>
                                        <li>If, at any stages it is found that you have submitted forged / false documents, or you fail to meet the eligibility criteria, <br>your admission will be cancelled and necessary legal action may be taken along with forfeiture fees.</li>
                                        <li>During the time of documents submission Matric/O-Levels certificates & mark sheet and Intermediate/O-Levels <br>certificate & mark sheet must be attested by IBCC as per <strong>HEC Policy</strong> and submitted within 90 days of Admission. <br>If not submitted Hamdard University holds the right to cancel admission.</li>
                                        <li>For result awaiting students, if their result do not meet eligibility criteria for the relevant program, Hamdard University <br>holds the right to cancel admission.</li>
                                        <li>The fee paid will be refunded as per <strong>HEC Policy</strong> in case you decide to withdraw. Only Tuition Fee refundable as per <br>Policy. Admission fee is non-refundable.  </li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Offer acceptance and Payment of Fee:</strong></td>
                            </tr>
                            <tr>
                                <td colspan="2">In order to secure your admission, please remit am amount of <strong>18900/-</strong> in the form of pay order/cash payable the <br><strong>Hamdard University, Karachi</strong> This admission is however vaild up to <strong>26th May, 2023.</strong> </td>
                            </tr>

                            <tr>
                                <td colspan="2">
                                <table border="1" width="69%">
                                    <tr align="center">
                                        <td><strong>First Semester Fee</strong></td>
                                        <td><strong>' . $admissionn_offer_amount . '/-</strong></td>
                                    </tr>
                                </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Bank account details:</strong></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <table border="1" width="69%">
                                    <tr align="center">
                                        <td>
                                            <strong>Manual Deposit:</strong><br>
                                            UBL Account Title: Hamdard University, Karachi <br>
                                            Account # 060588300266
                                        </td>
                                        <td>
                                            <strong>Online Payment:</strong><br>
                                            Meezan Account Title: Hamdard University Karachi<br>
                                            Account # 0131-0102804485
                                        </td>
                                    </tr>
                                </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2">With best wishes,</td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>

                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <table border="0" width="70%">
                                    <tr>
                                        <td>
                                            -----------------------------------------------------<br>
                                            <strong>Director Admission / Admission office</strong>
                                        </td>

                                    </tr>
                                </table>
                                </td>
                            </tr>
                          </table>';


        PDF::writeHTMLCell(294, 85, 2, 60, $table, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        $style7 = array('width' => 0.4, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 245, 210, 245, $style7);

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(42, 245, "Madinat-al-Hikmah, Hakim Mohammed Said Road, Karachi-74600, Pakistan.");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(30, 250, "Tel: (021)-111-102030 Main Campus, (021)-34531130, 34559779 Kashmir Road Campus,");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(10, 255, "(021)-36647162-3 North Nazimabad Campus     WhatsApp: 0311-4994995     Facebook: Hamdard University Pakistan");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(45, 260, "Website: www.hamdard.edu.pk     Email: admissions@hamdard.edu.pk");


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('OfferLetter.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+


    }
    public function editVoucherDetails(Request $request)
    {
        //        dd($request->voucher_no);
        //        dd($request);
        //        $voucher_list=DB::select("select * from STUDENT_BANK_VOUCHER_DETAIL
        //where voucher_no ='".$request->voucher_no."'");
        $d_date = date('d-m-Y', strtotime($request->issue_date));
        //dd($d_date);
        $today_date =  date('Y-m-d');
        //        dd($today_date);
        $date = strtotime("+5 day");
        //        dd($date);
        $due_date = date('Y-m-d', $date);
        //        $due_date=date('Y-m-d',strtotime($date));
        //        dd($due_date);
        if ($request->status == 'Pending') {
            StudentBankVoucherDetail::where('voucher_no', $request->voucher_no) // Assuming $id is the ID of the record you want to update
                ->update([
                    'due_date' => $due_date,
                    'issue_date' => $today_date,
                ]);
            return redirect()->back()->with('success', 'Updated Sucessfully');
        } else {
            return redirect()->back()->with('errors', 'Posted Voucher Can Not be Change ');
        }
    }
}
