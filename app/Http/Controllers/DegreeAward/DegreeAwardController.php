<?php

namespace App\Http\Controllers\DegreeAward;

use App\Http\Controllers\Controller;
use App\Models\College\ClgStdSibling;
use App\Models\College\ClgStudent;
use App\Models\College\ClgProgram;
use App\Models\College\ClgClass;
use App\Models\College\ClgStudentAttendance;
use App\Models\College\ClgStudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDF;
use Illuminate\Support\Facades\Session;

class DegreeAwardController extends Controller
{
    public function studentLogin()
    {
        return view('degree_award.student_login');
    }

    public function StudentLoginCheck(Request $request)
    {
        $input = $request->only('student_id', 'password');
        $user = $input['student_id'];
        $pass = md5($input['password']);

        $userdata = DB::select("select * from students_enrollment a where a.student_id='" . $user . "' and ( a.web_password = '" . $pass . "' OR a.master_password = '" . $pass . "' )  ");

        if (isset($userdata) && is_array($userdata) && count($userdata) > 0) {

            $std_id = $userdata[0]->student_id;

            $std_profile_session = DB::select("select student_name,student_id,father_name,reg_no,admission_date,
       admission_status,student_cell_no,student_email,student_nic,permanent_address,current_address,dob,gender,religion,
       marital_status from students_enrollment where student_id='" . $std_id . "' ");

            if (count($std_profile_session) <= 0) {
                //                dd('Student Status Not Active');
                return redirect()->route('degree-login')->withErrors(['message' => 'Student Status Not Active!']);
            }
            //            dd('Login Success');
            $request->session()->put(['userdata' => $userdata]);
            //            return redirect()->route('/convocation/user');
            return view('degree_award.dashboard', ['userdata' => $userdata]);
        } else {
            //            dd('Login failed Invalid Credentials');
            return redirect()->route('degree-login')->withErrors(['message' => 'Invalid credentials!']);
        }
    }

    public function convocationdashboard(Request $request)
    {
        $userprofile = $request->session()->get('userdata');
    }

    public function guest_add(Request $request)
    {

        $userprofile = $request->session()->get('userdata');
        if ($request['student_detail'][1]['s_name'] == null) {
            DB::statement("update students_enrollment set
            con_fsub_date='" . date('d-M-y') . "',convocation='" . $request->transaction_mode . "' where student_id='" . $userprofile[0]->student_id . "' ");
            return redirect()->back()->with('success', 'Information Saved Successfully');
        } else {
            foreach ($request['student_detail'] as $key => $value) {
                $student_language_certificate = DB::table('student_guest')->insert([
                    'student_id' => $request['std_id'],
                    'guest_name' => $value['s_name'],
                    'guest_nic' => $value['s_nic'],
                    'guest_relation' => $value['s_rel']
                ]);
            }
            //CONVOCATION_ID CON_FSUB_DATE CON_ATTEND
            //        DB::table('students_enrollment')->update([
            //            'convocation_id' => '27',
            //            'con_fsub_date' => date('d-M-y'),
            //            'con_attend' => $request->transaction_mode
            //        ])->where('student_id',$request['std_id']);
            DB::statement("update students_enrollment set
        con_fsub_date='" . date('d-M-y') . "',convocation='" . $request->transaction_mode . "' where  student_id='" . $userprofile[0]->student_id . "' ");
            return redirect()->back()->with('success', 'Information Saved Successfully');
        }
    }

    public function ConvocationCountDashboard()
    {
        $std_convocation_yes = DB::table('students_enrollment')
            ->where('convocation', 'Yes')
            ->count('student_id');
        $std_convocation_no = DB::table('students_enrollment')
            ->where('convocation', 'No')
            ->count('student_id');
        $student_data = DB::table('student_guest as a')
            ->join('students_enrollment as b', 'a.student_id', '=', 'b.student_id')
            ->select('b.student_name', 'a.student_id', 'a.guest_name', 'a.guest_relation')
            ->get();

        return view('convocation.convocation_statistics', [
            'std_convocation_yes' => $std_convocation_yes,
            'std_convocation_no' => $std_convocation_no, 'student_data' => $student_data
        ]);
    }

    public function ConvocationReport()
    {
        $query_report = [];
        $depart_id = '';
        $project_id = [];
        $faculty_id = [];
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        return view('convocation.convocation_report', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id
        ]);
    }

    public function ConvocationReportPosition()
    {
        $query_report = [];
        $depart_id = '';
        $project_id = [];
        $faculty_id = [];
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $convocation_year = DB::select("select CONVOCATION_YEAR, CONVOCATION_ID from STUDENT_CONVOCATION order by 1");
        $project = DB::select("select  project_id , project from  projects   where PROJECT_ID in (1,4 ,3)");
        return view('convocation.convocation_report_position', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id, 'convocation_year' => $convocation_year
        ]);
    }


    public function ConvocationReportPositionResult(Request $request)
    {
        // Get the search value from the request
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        $convocation_year = DB::select("select CONVOCATION_YEAR, CONVOCATION_ID from STUDENT_CONVOCATION order by 1");
        $convo_id = $request->convo_id;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $program_id = $request->depart_id;

        $request->session()->put(['convo_id' => $convo_id]);
        $request->session()->put(['projectid' => $project_id]);
        $request->session()->put(['facultyid' => $faculty_id]);
        $request->session()->put(['programid' => $program_id]);

        //DB::enableQueryLog();

        if ($faculty_id == null) {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("

select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
and     (se.PROJECT_ID =  '" . $project_id . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA

 ");
        } else {
            $query_report = DB::select("


select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
    and     (se.FACULTY_ID = '" . $faculty_id . "')
and     (se.PROJECT_ID =  '" . $project_id . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
    and se.PROGRAM_ID = '" . $program_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA
 ");
        }

        // Search in the title and body columns from the posts table
        return view('convocation.convocation_report_position', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'convocation_year' => $convocation_year
        ]);
    }
    public function ConvocationReportResult(Request $request)
    {
        // Get the search value from the request
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project_id,project from projects");
        $depart_id = $request->depart_id;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;

        $request->session()->put(['departid' => $depart_id]);
        $request->session()->put(['projectid' => $project_id]);
        $request->session()->put(['facultyid' => $faculty_id]);

        //DB::enableQueryLog();

        if ($faculty_id == null & $depart_id == "0") {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } elseif ($depart_id == "0") {
            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program, b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "' and a.faculty_id = '" . $faculty_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } else {
            //            $query_report=DB::select("
            //SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program , b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            //and a.program_id = '".$depart_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program ,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $project_id . "' and a.faculty_id = '" . $faculty_id . "'
and a.program_id = '" . $depart_id . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        }

        //dd(DB::getQueryLog());
        // Search in the title and body columns from the posts table
        return view('convocation.convocation_report', [
            'query_report' => $query_report, 'faculties' => $faculties,
            'project' => $project, 'depart_id' => $depart_id
        ]);
    }

    public function getprogramm(Request $request)
    {
        $input = $request->all();
        $search_data = DB::select("select program_id,program_name from programs where faculty_id = '" . $input['faculty_id'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function convocation_card(Request $request)
    {
        //        $emp_id = '1005400';
        $userprofile = $request->session()->get('userdata');

        $conv = DB::table('students_enrollment')
            ->select('*')
            ->where('student_id', $userprofile[0]->student_id)
            ->first();
        $conv_guest = DB::table('student_guest')
            ->select('*')
            ->where('student_id', $userprofile[0]->student_id)
            ->get();

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle($conv->student_name . ' Card');
        PDF::SetSubject('Convocation Card');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        // add a page
        PDF::AddPage();

        // set some text to print

        $image = '';
        $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
            ->where('student_id', $userprofile[0]->student_id)
            ->first();

        isset($image_blob) ? $image = $image_blob->pic : '';
        //        $image = $image_blob;
        $img_base64_encoded = 'data:image/jpg;base64,' . chunk_split(base64_encode(isset($image) ? $image : ''));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        //        $logo= url("/public/assets/images/hu_emp_profile.jpg");
        //        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 40, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   51, 'DF', "",  array(209, 226, 216));
        $logo1 = url("/public/assets/images/convo2.png");
        PDF::Image($logo1, 60, 1, 88, 26, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetFont('helvetica', 'B', 23);
        //        PDF::Text(58, 3, "25 Convocation Ceremony 2023");

        // PDF::setCellHeightRatio(0.1);
        //        PDF::SetFont('helvetica','', 19);
        //        PDF::Text(73, 11, "In Pursuit of Excellence");


        //        PDF::SetFont('helvetica','C', 12);
        //        //PDF::line(85,25,125,25);
        //        PDF::Text(88, 20, "Student Details");

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(250, 28, 250, 28, $style7);

        PDF::SetFont('helvetica', 'B', 18);
        //        PDF::Text(50, 30, $emp->emp_name);
        PDF::Text(5, 30, $conv->student_name);
        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(5, 37.5, "Student Id: " . $conv->student_id);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(5, 41.5, "Student Roll No: " . $conv->roll_no);

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 46, "Born on: " . date('d-M-y', strtotime($conv->dob)));

        //        PDF::SetFont('helvetica','I', 10);
        //        PDF::Text(12, 48, "(Verified ".$emp->emp_status.")");

        $cell = url("/public/assets/images/phone-icn.jpg");
        PDF::Image($cell, 5, 50, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 50, $conv->student_cell_no . ", ");

        $mail = url("/public/assets/images/mail-icn.jpg");
        PDF::Image($mail, 5, 55, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(10, 55, $conv->student_email);

        $locationIcon = url("/public/assets/images/location-icn.jpg");
        PDF::Image($locationIcon, 5, 60, 5, 5, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetFont('helvetica', 'R', 12);
        PDF::MultiCell(200, 60, $conv->current_address, 0, 'L', 0, 1, 10, 60, true, 0, false, true, 0);
        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(5, 70, 'Student Father NIC :' . $conv->father_nic);
        PDF::Text(5, 74, 'Student Gr No :' . $conv->gr_no);
        PDF::Text(65, 37, 'Father Cell No :' . $conv->father_cell_no);
        PDF::Text(65, 41, 'Admission Date :' . $conv->admission_date);
        PDF::Text(65, 45, 'Father Name :' . $conv->father_name);
        PDF::Ln(4);

        PDF::StartTransform();
        /*   $image = '';
             //if ($val->ticket_owner_type == 'Student'  ){
                 $image_blob = \Illuminate\Support\Facades\DB::table('students_pictures')
                     ->where('student_id',$val->student_id)
                     ->first();

                 isset($image_blob) ? $image = $image_blob->pic : '';
                 ?>
             <td><img src="data:image/jpg;base64,{{ chunk_split(base64_encode(isset($image) ? $image : '')) }}"></td>
*/
        // set clipping mask
        PDF::StarPolygon(180, 40, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($image, 158, 18, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();
        PDF::Ln(6);
        PDF::SetFont('helvetica', 'C', 12);

        $designation = '<table border="1" cellpadding="1">
<tr>
<td colspan="5" style="font-size: 18px; font-weight: bold;">Guest Details</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Guest Name</strong></td>
      <td><strong>Guest NIC</strong></td>
      <td><strong>Relation With Guest</strong></td>
      </tr>';
        //        $i = 0;
        foreach ($conv_guest as $od) {
            //            $designationN = $i+20;
            $designation .= '<tr style="font-size: 10px;">
                                <td>' . $od->guest_name . '</td>
                                <td>' . $od->guest_nic . '</td>
                                <td>' . $od->guest_relation . '</td>
                            </tr>';
            //            $i++;
        }

        $designation .= '</table>';

        PDF::writeHTMLCell(150, 75, 4, 85, $designation, 0, 0, 0, true, '', true);

        //        PDF::Ln(25);
        //
        //        PDF::SetLineStyle(array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'SOLID' => 4, 'color' => array(0, 0, 0)));
        //        PDF::SetFillColor(255,255,255);
        //        PDF::SetTextColor(0,0,0);
        //        $text="DUMMY";
        //
        //        PDF::Cell(50, 20, $text, 1, 1, 'L', 0, 0);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 120, "Note:");
        PDF::Text(10, 130, "1.Applicants are required to attached photocopies of the following along with convocation form.");
        PDF::Text(15, 134.5, "•	Matriculation Certificate");
        PDF::Text(15, 137.5, "•	Computerized National Identity Card (CNIC) of applicant & guests");
        PDF::Text(15, 140.5, "•	Enrollment Card");
        PDF::Text(15, 143.5, "•	Clearance Certificate");
        PDF::Text(15, 146.5, "•	Final Transcript");
        PDF::Text(10, 151, "2. Duly filled form with payment receipt can be submitted at");
        PDF::Text(15, 155, "• Hamdard University (Main Campus, City Campus & Islamabad Campus)");
        PDF::Text(15, 159, "• Hamdard University Hospitals (Naimat Begum, Dental & Taj Medical Complex)");
        PDF::Text(10, 164, "3. Payment of Rs. 10,000/-, voucher can be submitted at any branch of UBL or online account");
        PDF::Text(15, 168.5, "• Title of Account:		Hamdard University");
        PDF::Text(15, 172, "•	Bank Name:			United Bank Limited");
        PDF::Text(15, 175, "•	Branch:				City Branch Karachi");
        PDF::Text(15, 178, "•	Branch Code:			0605");
        PDF::Text(15, 181, "•	A/C No.				88300266");
        PDF::Text(15, 184, "•	IBAN No.			PK72UNIL011060588300266");
        PDF::Text(15, 187, "•	Swift Code:			UNILPKKA");
        PDF::Text(10, 191, "4. The academic costumes, gown and invitations cards will be distributed ONLY on the Rehearsal day (Friday February 24, 2023)");
        PDF::Text(10, 194, "at the Main Campus.");
        PDF::Text(10, 197.5, "5. For collection of academic costumes, gown and invitations cards, original enrollment card is COMPULSORY.");
        PDF::Text(10, 201, "6. It is mandatory to attend the rehearsal and also filling graduate form for all graduating students.");
        PDF::Text(10, 205, "7. Providing wrong information in the Convocation form would lead to removing of name from Convocation list/scroll.");
        PDF::Text(10, 209, "8. Two passport size photographs of student with blue background.");
        PDF::Text(10, 213, "9. Only blood relative guests are allowed, guests below 18 years of age are not allowed.");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 250, "Print Date: " . date('d-M-y'));

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-Convocation-card.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }
    public  function convocation_report(Request $request)
    {
        $departid = $request->session()->get('departid');
        $projectid = $request->session()->get('projectid');
        $facultyid = $request->session()->get('facultyid');
        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
        $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
        $program = DB::select("select program_id,program_name from programs where program_id = '" . $departid . "' ");

        if ($facultyid == null & $departid == "0") {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");

            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } elseif ($departid == "0") {
            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program, b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.father_name, a.gr_no, a.program,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "' and a.faculty_id = '" . $facultyid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        } else {
            //            $query_report=DB::select("
            //SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program , b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."' and a.faculty_id = '".$faculty_id."'
            //and a.program_id = '".$depart_id."'
            // ");
            $query_report = DB::select("
SELECT a.student_id, a.student_name, a.gr_no, a.father_name, a.program ,
LISTAGG(b.guest_name, ', ') WITHIN GROUP (ORDER BY b.guest_name) as guest_name,c.reg_no,
LISTAGG(b.guest_nic, ', ') WITHIN GROUP (ORDER BY b.guest_nic) as guest_cnic
FROM STUDENTS_ENROLLMENT_REPORT a
INNER JOIN student_guest b ON b.student_id = a.student_id
INNER JOIN students_enrollment c ON c.student_id = a.student_id
WHERE a.project_id = '" . $projectid . "' and a.faculty_id = '" . $facultyid . "'
and a.program_id = '" . $departid . "'
group by a.student_id, a.student_name, a.father_name, a.program, a.gr_no,c.reg_no
 ");
        }

        //        dd($faculties[0]->faculty,$project[0]->project,$program[0]->program_name);
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {
            $departid = Session::get('departid');
            $projectid = Session::get('projectid');
            $facultyid = Session::get('facultyid');
            $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
            $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
            $program = DB::select("select program_id,program_name from programs where program_id = '" . $departid . "' ");
            //            dd($program);
            //            $pdf->SetAutoPageBreak(true, 0);

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(23, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            if ($project != null) {
                $pdf->Text(23, 9, $project[0]->project);
            }

            $pdf->SetFont('helvetica', 'R', 9);
            if ($faculties != null) {
                $pdf->Text(23, 13, $faculties[0]->faculty);
            }
            $pdf->SetFont('helvetica', 'R', 9);

            if ($program != null) {
                $pdf->Text(23, 17, $program[0]->program_name);
            }
            //            PDF::SetFont('helvetica', 'R', 8);
            ////            PDF::Text(120, 1, "HAMDARD UNIVERSITY");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);

            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation Report');
        PDF::SetSubject('Convocation Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        //        PDF::setPrintHeader(true);
        PDF::SetFont('helvetica', 'B', 10);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>CMS Id</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 155px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 155px;"><strong>Father Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Enrollment No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 250px;"><strong>Guest Name</strong></td>
  <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;"><strong>Guest CNIC</strong></td>

          </tr>';

        $i = 0;
        $test = 0;

        foreach ($query_report as $key => $val) {
            //            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;padding: 1rem;text-align: center;">

                            <td style="width: 35px;">' . ++$key . '</td>
                            <td style="width: 59px;">' . $val->student_id . '</td>
                             <td style="width: 155px;">' . $val->student_name . '</td>
                                                                                   <td style="width: 155px;">' . $val->father_name  . '</td>
                                                      <td style="width: 100px;">' . $val->reg_no . '</td>
                                                        <td style="width: 250px;">' . $val->guest_name . '</td>

                            <td>' . $val->guest_cnic . '</td>
                        </tr>';
            $i++;
        }
        $designation .= '</table>';

        PDF::writeHTMLCell(185, 125, 28, 32, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************


        //        ***********************************************************************

        PDF::Output('Convocation Report.pdf', 'I');
    }
    public  function convocation_position_report(Request $request)
    {
        $convo_id = $request->session()->get('convo_id');
        $projectid = $request->session()->get('projectid');
        $facultyid = $request->session()->get('facultyid');
        $programid = $request->session()->get('programid');
        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
        $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
        $program = DB::select("select CONVOCATION_YEAR from STUDENT_CONVOCATION where CONVOCATION_ID = '" . $convo_id . "' ");

        if ($facultyid == null) {

            //            $query_report=DB::select("SELECT a.student_id, a.student_name, a.father_name, a.program, a.gr_no,b.guest_name,c.reg_no
            //FROM STUDENTS_ENROLLMENT_REPORT a
            //INNER JOIN student_guest b ON b.student_id = a.student_id
            //INNER JOIN students_enrollment c ON c.student_id = a.student_id
            //WHERE a.project_id = '".$project_id."'
            // ");
            $query_report = DB::select("

select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
and     (se.PROJECT_ID =  '" . $projectid . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA

 ");
        } else {
            $query_report = DB::select("


select  pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS
,     (select  to_char(max(entry_date),'dd-MON-RRRR') from  students_exams where student_id = se.student_id ) POSTING_DATE
, ( select cgpa
                from cgpa_students_excluding_f
                where student_id = se.student_id ) CGPA
    from
        students_enrollment_report se
        , main_class_codes mcc
        , programs pg
     where
            se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
    and     mcc.PROGRAM_ID = pg.PROGRAM_ID
    and     (se.FACULTY_ID = '" . $facultyid . "')
and     (se.PROJECT_ID =  '" . $projectid . "')
    and     se.CONVOCATION_ID = '" . $convo_id . "'
    and se.PROGRAM_ID = '" . $programid . "'
order by pg.PROGRAM_NAME  , se.STUDENT_ID , se.STUDENT_NAME , se.FATHER_NAME, se.REG_NO , se.SCROLL_STATUS,  CGPA
 ");
        }

        //        dd($faculties[0]->faculty,$project[0]->project,$program[0]->program_name);
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {
            $convo_id = Session::get('convo_id');
            $projectid = Session::get('projectid');
            $facultyid = Session::get('facultyid');
            $programid = Session::get('programid');
            $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
            $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
            $program = DB::select("select convocation_year from STUDENT_CONVOCATION where CONVOCATION_ID = '" . $convo_id . "' ");
            $program_id = DB::select("select program_id,program_name from programs where program_id = '" . $programid . "'");
            //            dd($program);
            //            $pdf->SetAutoPageBreak(true, 0);
            //            DB::select("select program_id,program_name from programs where faculty_id = '".$input['faculty_id']."'");

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(23, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            if ($project != null) {
                $pdf->Text(23, 9, $project[0]->project);
            }

            $pdf->SetFont('helvetica', 'R', 9);
            if ($faculties != null) {
                $pdf->Text(23, 13, $faculties[0]->faculty);
            }
            $pdf->SetFont('helvetica', 'R', 9);

            if ($program != null) {
                $pdf->Text(23, 17, $program[0]->convocation_year);
            }
            if ($program_id != null) {
                $pdf->Text(23, 21, $program_id[0]->program_name);
            }
            //            PDF::SetFont('helvetica', 'R', 8);
            ////            PDF::Text(120, 1, "HAMDARD UNIVERSITY");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);

            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation Report');
        PDF::SetSubject('Convocation Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        //        PDF::setPrintHeader(true);
        PDF::SetFont('helvetica', 'B', 10);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>CMS Id</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Enrollment No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Father Name</strong></td>

      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 110px;"><strong>Scroll Status</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>CGPA</strong></td>

          </tr>';

        $i = 0;
        $test = 0;

        foreach ($query_report as $key => $val) {
            //            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;padding: 1rem;text-align: center;">

                            <td style="width: 35px;">' . ++$key . '</td>
                            <td style="width: 59px;">' . $val->student_id . '</td>
                            <td style="width: 100px;">' . $val->reg_no . '</td>
                             <td style="width: 185px;">' . $val->student_name . '</td>
                                                                                   <td style="width: 185px;">' . $val->father_name  . '</td>

                                                        <td style="width: 110px;">' . $val->scroll_status . '</td>

                            <td style="width: 60px;">' . $val->cgpa . '</td>
                        </tr>';
            $i++;
        }
        $designation .= '</table>';

        PDF::writeHTMLCell(185, 125, 39, 32, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************


        //        ***********************************************************************

        PDF::Output('Convocation Report Position.pdf', 'I');
    }
}
