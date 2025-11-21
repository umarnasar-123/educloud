<?php

namespace App\Http\Controllers\Oric;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOricNewSubmissionPost;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Statement;
use PDF;
use function PHPUnit\Framework\isEmpty;

class OricdataController extends Controller
{
    public function newSubmission()
    {

        $project = DB::select("select * from projects where enable_flag='Y'");
        $desig = DB::select(" select * from emp_designation");
        $department = DB::select(" select * from DEPARTMENTS");
        $facility = DB::select(" select * from faculties");
        return view('oric.new_submission')->with(['project' => $project, 'desig' => $desig, 'department' => $department, 'facility' => $facility]);
    }

    public function oricNewSubmissionPost(StoreOricNewSubmissionPost $request)
    {
        $input = $request->all();
        $research_type = $input['research_type'];
        $author = $input['authors'];
        //dd($input['authors']);

        $area = strip_tags($input['area']);
        $employee_id = $input['emp_id'];

        $start = (!is_null($input['start_date']) ? date("d/m/Y", strtotime($input['start_date'])) : null);

        $venue_name = (!is_null($input['venue_name'])) ? $input['venue_name'] : null;

        $end = (!is_null($input['end_date']) ? date("d/m/Y", strtotime($input['end_date'])) : null);
        //  dd($end);
        $created_date = date("Y-m-d h:i:s");

        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n-d-Y');
        $current_time = $mytime->format('n/d/Y H-i-s A');

        $files = [];
        if (isset($input['file'])) {
            foreach ($input['file'] as $file) {
                //                $file = $request->file('file');
                $file_extension = $file->extension();
                $filename = str_replace(' ', '_', $current_date . time() . rand(1, 999) . '-' . $employee_id . '.' . $file_extension);
                    $destinationPath = public_path('/oric_data/oric_proposal_submission');
                //dd($destinationPath);
                $file->move($destinationPath, $filename);
                $files[] = $filename;
            }
        } else {
            $filename = '';
            $file_extension = '';
        }
        if (!empty($files)) {

            $filepath = $file->filename = json_encode($files);
        } else {

            $filepath = '';
        }

        $type_character = $input['type_character'];

        $project_name = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['project'])));
        $venue = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($venue_name)));
        $title = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['title'])));
        $journal = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['journal_name'])));
        $summary = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($area));


        $pro_novelty_idea = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_novelty_idea'])));
        $pro_novelty_appli_outcome = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_novelty_appli_outcome'])));
        $pro_expertise_area = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_expertise_area'])));
        $pro_suit_instrument = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_suit_instrument'])));
        $pro_suit_tool = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_suit_tool'])));
        $pro_viability = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_viability'])));
        $pro_no_relevent_pub = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_no_relevent_pub'])));
        $pro_era_approval = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_era_approval'])));
        $pro_coll_research = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_coll_research'])));
        $pro_sustainability_continuity = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_sustainability_continuity'])));
        $pro_bhu_publications = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_bhu_publications'])));
        $pro_eco_services_comm = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_eco_services_comm'])));
        $pro_benefit_of_society = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_benefit_of_society'])));
        $pro_budget_justi = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_budget_justi'])));
        $pro_area = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pro_area'])));
        $pub_comp_ref = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pub_comp_ref'])));
        $HURC_NO= "41";
        if ($research_type == 'publication') {
            //dd('pub');

            $insert = DB::table('oric_new_submission')->insert([
                'EMP_ID' => $input['emp_id'],
                'EMP_NAME' => $input['emp_name'],
                'EMP_DESG' => $input['designation'],
                'EMP_DEPT' => $input['dept'],
                'FACULTY' => $input['faculty'],
                'PROJECT' => $project_name,
                'RESEARCH_TYPE' => $input['research_type'],
                'TITLE' => $title,
                'FUND_REQ' => $input['fund_request_amt'],
                'START_DATE' => DB::raw("TO_DATE('" . $start . "','dd/mm/yyyy')"),
                'END_DATE' => DB::raw("TO_DATE('" . $end . "','dd/mm/yyyy')"),
                'SUMMARY' => $summary,
                'CREATED_AT' => $created_date,
                'FILE_PATH' => $filepath,
                'ID' => DB::raw('ORIC_SUBMISSION_SEQ.NEXTVAL'),
                'JOURNAL_NAME' => $journal,
                'VENUE' => $venue,
                'TYPE_CHARACTER' => $type_character,
                'FACULTIES_SHORT_CODE' => $input['faculties_code'],
                'PRO_NOVELTY_IDEA' => $pro_novelty_idea,
                'PRO_NOVELTY_APPLI_OUTCOME' => $pro_novelty_appli_outcome,
                'PRO_EXPERTISE_AREA' => $pro_expertise_area,
                'PRO_SUIT_INSTRUMENT' => $pro_suit_instrument,
                'PRO_SUIT_TOOL' => $pro_suit_tool,
                'PRO_VIABILITY' => $pro_viability,
                'PRO_NO_RELEVENT_PUB' => $pro_no_relevent_pub,
                'PRO_ERA_APPROVAL' => $pro_era_approval,
                'PRO_COLL_RESEARCH' => $pro_coll_research,
                'PRO_SUSTAINABILITY_CONTINUITY' => $pro_sustainability_continuity,
                'PRO_BHU_PUBLICATIONS' => $pro_bhu_publications,
                'PRO_ECO_SERVICES_COMM' => $pro_eco_services_comm,
                'PRO_BENEFIT_OF_SOCIETY' => $pro_benefit_of_society,
                'PRO_BUDGET_JUSTI' => $pro_budget_justi,
                'PRO_AREA' => $pro_area,
                'PUB_COMP_REF' => $pub_comp_ref,
                'HURC_NO' => $HURC_NO
            ]);



            $last_id = DB::table('oric_new_submission')->select('id', 'created_at')->orderByDesc('created_at')->first();
            $created_at = date('d-M-y');
            //dd($created_at);
            $id = $last_id->id;
            foreach ($author as $val) {
                $name = $val['author_name'];
                $sno = $val['sno'];

                $insert = DB::insert("insert into oric_add_authors (id,sno,author_name,created_at) values ('" . $id . "','" . $sno . "','" . $name . "','" . $created_at . "')");
            }
        } else {

            $insert = DB::insert("insert into oric_new_submission (EMP_ID,EMP_NAME,EMP_DESG,EMP_DEPT,FACULTY,PROJECT,
                                 RESEARCH_TYPE,TITLE,FUND_REQ,START_DATE,END_DATE,SUMMARY,CREATED_AT,FILE_PATH,ID,JOURNAL_NAME,VENUE,
                                 TYPE_CHARACTER,FACULTIES_SHORT_CODE,PRO_NOVELTY_IDEA,PRO_NOVELTY_APPLI_OUTCOME,PRO_EXPERTISE_AREA,
                                 PRO_SUIT_INSTRUMENT,PRO_SUIT_TOOL,PRO_VIABILITY,PRO_NO_RELEVENT_PUB,PRO_ERA_APPROVAL,PRO_COLL_RESEARCH,
                                 PRO_SUSTAINABILITY_CONTINUITY,PRO_BHU_PUBLICATIONS,PRO_ECO_SERVICES_COMM,PRO_BENEFIT_OF_SOCIETY,
                                 PRO_BUDGET_JUSTI,PRO_AREA,PUB_COMP_REF,HURC_NO) values
            ('" . $input['emp_id'] . "','" . $input['emp_name'] . "','" . $input['designation'] . "','" . $input['dept'] . "','" . $input['faculty'] . "',
            '" . $project_name . "','" . $input['research_type'] . "','" . $title . "','" . $input['fund_request_amt'] . "',
            TO_DATE('" . $start . "','dd/mm/yyyy'), TO_DATE('" . $end . "','dd/mm/yyyy'),'" . $summary . "','$created_date','$filepath',
            ORIC_SUBMISSION_SEQ.NEXTVAL,'" . $journal . "','" . $venue . "', '" . $type_character . "','" . $input['faculties_code'] . "',
            '" . $pro_novelty_idea . "','" . $pro_novelty_appli_outcome . "','" . $pro_expertise_area . "','" . $pro_suit_instrument . "'
            ,'" . $pro_suit_tool . "','" . $pro_viability . "','" . $pro_no_relevent_pub . "','" . $pro_era_approval . "',
            '" . $pro_coll_research . "','" . $pro_sustainability_continuity . "','" . $pro_bhu_publications . "','" . $pro_eco_services_comm . "',
            '" . $pro_benefit_of_society . "','" . $pro_budget_justi . "','" . $pro_area . "','" . $pub_comp_ref . "','".$HURC_NO."')");
        }


        return redirect('/new/submission');
    }

    public function newSubmissionList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $summary_details = DB::select("select id,hurc_no,emp_id,emp_name,emp_desg,emp_dept,faculty,FACULTIES_SHORT_CODE,project,research_type,title
       ,journal_name,fund_req,start_date,end_date,summary,venue,sub_committee_remarks,sub_committee_approval,main_committee_remarks,
       main_committee_approval,created_at,file_path,level1,level1_remarks,level1_approval_date,
       level2,level2_remarks,level2_approval_date,level3,level3_remarks,level3_approval_date,
       level4,level4_remarks,level4_approval_date,type_character from oric_new_submission where emp_id='" . $emp_id . "' order by id desc");
        //dd($summary_details);

        return view('oric.oric_submission_details')->with(['summary_details' => $summary_details]);
    }

    public function generalOricList(){
        $summary_details = DB::select("select id,hurc_no,emp_id,emp_name,emp_desg,emp_dept,faculty,FACULTIES_SHORT_CODE,project,research_type,title
       ,journal_name,fund_req,start_date,end_date,summary,venue,sub_committee_remarks,sub_committee_approval,main_committee_remarks,
       main_committee_approval,created_at,file_path,level1,level1_remarks,level1_approval_date,
       level2,level2_remarks,level2_approval_date,level3,level3_remarks,level3_approval_date,
       level4,level4_remarks,level4_approval_date,type_character from oric_new_submission where level4='A'  order by emp_name desc  ");
        //dd($summary_details);

        return view('oric.general_oric_list')->with(['summary_details' => $summary_details]);


    }



    public function allSubmissionDetailsViewReport(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $id = base64_decode($request->id);
        $type = base64_decode($request->research_type);
        $emp_id_req = base64_decode($request->emp_id);
        //dd($emp_id_req);
        $summary_details = DB::select("select id,emp_id,emp_name,emp_desg,emp_dept,faculty,faculties_short_code,project,research_type,title
       ,journal_name,fund_req,start_date,end_date,summary,venue,PRO_NOVELTY_IDEA,PRO_NOVELTY_APPLI_OUTCOME,PRO_EXPERTISE_AREA,
       PRO_SUIT_INSTRUMENT,PRO_SUIT_TOOL,PRO_VIABILITY,PRO_NO_RELEVENT_PUB,PRO_ERA_APPROVAL,PRO_COLL_RESEARCH,PRO_SUSTAINABILITY_CONTINUITY,
       PRO_BHU_PUBLICATIONS,PRO_ECO_SERVICES_COMM,PRO_BENEFIT_OF_SOCIETY,PRO_BUDGET_JUSTI,PRO_AREA,sub_committee_remarks,sub_committee_approval,
       main_committee_remarks,
       main_committee_approval,created_at,file_path,level1,level1_remarks,level1_approval_date,
       level2,level2_remarks,level2_approval_date,level3,level3_remarks,level3_approval_date,
       level4,level4_remarks,level4_approval_date,type_character,pub_comp_ref from oric_new_submission where emp_id='" . $emp_id_req . "' and id ='" . $id . "'");
        //dd($summary_details);

        $authors = DB::select("select * from oric_add_authors where  id ='" . $summary_details[0]->id . "'");

        $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $emp_id_req . "'");
        if ($type == 'publication') {

            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('ORIC');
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

            //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
            $userutl = public_path('assets/images/payslip-logo.jpg');

            //$userutl="payslip-logo.jpg";
            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);
            // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
            //
            //        $image_file = 'images/Footerimage.jpg';

            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            // PDF::setCellHeightRatio(0.1);
            PDF::SetFont('times', '', 15);
            PDF::Text(66, 10, "A Project of Hamdard University");


            PDF::SetFont('times', '', 13);
            //        PDF::line(70,24,130,24);
            PDF::Text(90, 18, "ORIC");

            PDF::SetFont('times', '', 10);
            //            PDF::line(62,30,138,30);
            PDF::Text(5, 5, "Date: " . date('d-M-y', strtotime($summary_details[0]->created_at))  . "   ");

            $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 38, 205, 38, $style1);

            $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 44, 205, 44, $style2);

            $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 50, 205, 50, $style3);

            $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(33, 32, 33, 57, $style4);

            $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(125, 44, 125, 57, $style5);

            $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(140, 44, 140, 57, $style6);

            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(175,44,175,57,$style7);

            //        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(194,32,194,57,$workhr);


            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(165,32,165,57,$style7);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 33, "ID                             " .  $summary_details[0]->emp_id . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 33, "Project :    " .  $summary_details[0]->project . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 39, "Name                       " . $summary_details[0]->emp_name . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 39, "Faculty :   " . $summary_details[0]->faculties_short_code . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 45, "Designation             " . $summary_details[0]->emp_desg . "  ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 51, "Department            " . $summary_details[0]->emp_dept . " ");


            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 45, "D.O.A");
if($user_profile[0]->appointment_date==''){
    $appoint_date='-';

}else{

    $appoint_date=date("d-M-Y", strtotime($user_profile[0]->appointment_date));

}
            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 45, "  " . $appoint_date . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 51, "Status");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 51, "  " . $user_profile[0]->emp_status . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(164, 33, " ");

            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(165, 39, "Current Balance");
            //
            //        PDF::SetFont('times','B', 10);
            //
            //        PDF::Text(167, 45, "CL          " );
            //
            //
            //        PDF::SetFont('times','B', 10);
            //
            //
            //        PDF::Text(167, 51, "EL          ");
            //
            //        PDF::Text(188, 51, "          8 ");
            //
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 40, "Work");
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 45, "Hour");

            PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
            PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');


            PDF::SetFont('times', 'B', 20);
            PDF::Text(60, 60, "Research Type : " . strtoupper($summary_details[0]->research_type) . " ");
            $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(60, 69, 162, 69, $Research);

            PDF::SetFont('times', 'B', 15);
            PDF::Text(88, 70, "Attributes");

            //        PDF::SetFont('times','B', 15);
            PDF::Text(5, 78, "");

            PDF::SetFont('times', 'R', 10);
            $html = '
    <h3 style="font-weight:700;"><b>Publication Title :</b></h3>
    <p>' . $summary_details[0]->title . '</p>
    <h3 style="font-weight:700;"><b>Journal Name :</b></h3>
    <p>' . $summary_details[0]->journal_name . '</p>

    <h3 style="font-weight:700;"><b>Author Name :</b></h3>';

            if (count($authors)) {
                foreach ($authors as $data) {
                    $html .= '<p>' . $data->sno . '.' . $data->author_name . '</p>';
                }
            } else {
                $html .= '<p>-</p>';
            }
            $html .= '

    <h3 style="font-weight:700;"><b>Publication Complete Reference :</b>  ' . $summary_details[0]->pub_comp_ref . '</h3>
    <h3 style="font-weight:700;"><b>Type :</b>  ' . $summary_details[0]->type_character . '</h3>
      <h3 style="font-weight:700;"><b>Fund Request :</b>  ' . number_format($summary_details[0]->fund_req) . '</h3>
      <h3 style="font-weight:700;"><b>Date of Publication :</b>  ' . date("d-M-y", strtotime($summary_details[0]->end_date)) . '</h3>
       <h3 style="font-weight:700;"><b>Summary :</b></h3>
        <p>' . strip_tags($summary_details[0]->summary) . '</p>


  ';
            PDF::writeHTML($html, false, false, true, false, '');

            PDF::Output('HU-' . $summary_details[0]->emp_id . '.pdf', 'I');
        } elseif ($type == 'projects') {

            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('ORIC');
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
            //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
            $userutl = public_path('assets/images/payslip-logo.jpg');

            //$userutl="payslip-logo.jpg";
            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);
            // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
            //
            //        $image_file = 'images/Footerimage.jpg';

            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            // PDF::setCellHeightRatio(0.1);
            PDF::SetFont('times', '', 15);
            PDF::Text(66, 10, "A Project of Hamdard University");


            PDF::SetFont('times', '', 13);
            //        PDF::line(70,24,130,24);
            PDF::Text(90, 18, "ORIC");

            PDF::SetFont('times', '', 10);
            //            PDF::line(62,30,138,30);
            PDF::Text(5, 5, "Date: " . date('d-M-y', strtotime($summary_details[0]->created_at))  . "   ");



            $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 38, 205, 38, $style1);

            $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 44, 205, 44, $style2);

            $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 50, 205, 50, $style3);

            $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(33, 32, 33, 57, $style4);

            $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(125, 44, 125, 57, $style5);

            $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(140, 44, 140, 57, $style6);

            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(175,44,175,57,$style7);

            //        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(194,32,194,57,$workhr);


            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(165,32,165,57,$style7);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 33, "ID                             " .  $summary_details[0]->emp_id . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 33, "Project :    " .  $summary_details[0]->project . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 39, "Name                       " . $summary_details[0]->emp_name . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 39, "Faculty :   " . $summary_details[0]->faculties_short_code . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 45, "Designation             " . $summary_details[0]->emp_desg . "  ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 51, "Department            " . $summary_details[0]->emp_dept . " ");


            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 45, "D.O.A");
            if($user_profile[0]->appointment_date ==''){
                $date_of_appoint='-';
            }else{
                $date_of_appoint=date("d-M-y", strtotime($user_profile[0]->appointment_date));

            }

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 45, "  " . $date_of_appoint  . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 51, "Status");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 51, "  " . $user_profile[0]->emp_status . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(164, 33, " ");

            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(165, 39, "Current Balance");
            //
            //        PDF::SetFont('times','B', 10);
            //
            //        PDF::Text(167, 45, "CL          " );
            //
            //
            //        PDF::SetFont('times','B', 10);
            //
            //
            //        PDF::Text(167, 51, "EL          ");
            //
            //        PDF::Text(188, 51, "          8 ");
            //
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 40, "Work");
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 45, "Hour");

            PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
            PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

            PDF::SetFont('times', 'B', 20);
            PDF::Text(65, 60, "Research Type : " . strtoupper($summary_details[0]->research_type) . " ");
            $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(65, 69, 155, 69, $Research);

            PDF::SetFont('times', 'B', 15);
            PDF::Text(88, 70, "Attributes");

            //        PDF::SetFont('times','B', 15);
            PDF::Text(5, 78, "");


            PDF::SetFont('times', 'R', 10);
            $html = '
    <h3 style="font-weight:700;"><b>Project Title :</b></h3>
    <p>' . $summary_details[0]->title . '</p>
    <h3 style="font-weight:700;"><b>NOVELTY :</b></h3>

   <h3 style="font-weight:700;"><b>Idea :</b></h3>
    <p>' . $summary_details[0]->pro_novelty_idea . '</p>

    <h3 style="font-weight:700;"><b>Application / Outcome :</b></h3>
    <p>' . $summary_details[0]->pro_novelty_appli_outcome . '</p>

    <h3 style="font-weight:700;"><b>EXPERTISE/AREA OF RESEARCH (PI & Co-PI) </b></h3>

    <h3 style="font-weight:700;"><b>METHODOLOGY </b></h3>

    <h3 style="font-weight:700;"><b>Suitability of Instrument :</b></h3>
    <p>' . $summary_details[0]->pro_suit_instrument . '</p>

    <h3 style="font-weight:700;"><b>Suitability of Data Tools :</b></h3>
    <p>' . $summary_details[0]->pro_suit_tool . '</p>

     <h3 style="font-weight:700;"><b>VIABILITY :</b></h3>
     <p>' . $summary_details[0]->pro_viability . '</p>

      <h3 style="font-weight:700;"><b>NO. OF RELEVANT PUBLICATIONS OWNED BY PI & COPI: </b></h3>
     <p>' . $summary_details[0]->pro_no_relevent_pub . '</p>

      <h3 style="font-weight:700;"><b>ERB APPROVAL REQUIRED : </b> ' . $summary_details[0]->pro_era_approval . ' </h3>

        <h3 style="font-weight:700;"><b>COLLABORATIVE RESEARCH : </b> ' . $summary_details[0]->pro_coll_research . ' </h3>

      <h3 style="font-weight:700;"><b>SUSTAINABILITY AND CONTINUITY OF THE PROJECT :</b></h3>
     <p>' . $summary_details[0]->pro_sustainability_continuity . '</p>

     <h3 style="font-weight:700;"><b>BENEFIT TO HAMDARD UNIVERSITY </b></h3>

     <h3 style="font-weight:700;"><b>Publications :</b></h3>
     <p>' . $summary_details[0]->pro_bhu_publications . '</p>

     <h3 style="font-weight:700;"><b>Economic (Services, Commercialization) :</b></h3>
     <p>' . $summary_details[0]->pro_eco_services_comm . '</p>

      <h3 style="font-weight:700;"><b>BENEFIT TO SOCIETY :</b></h3>
     <p>' . $summary_details[0]->pro_benefit_of_society . '</p>

      <h3 style="font-weight:700;"><b>BUDGET JUSTIFICATION :</b></h3>
     <p>' . $summary_details[0]->pro_budget_justi . '</p>

     <h3 style="font-weight:700;"><b>GANT CHART (TIME SCHEDULE) :</b></h3>
     <p>' . strip_tags($summary_details[0]->pro_area) . '</p>

      <h3 style="font-weight:700;"><b>Fund Request :</b>  ' . number_format($summary_details[0]->fund_req) . '</h3>
      <h3 style="font-weight:700;"><b>Start Date :</b>  ' . date("d-M-y", strtotime($summary_details[0]->start_date)) . '</h3>
      <h3 style="font-weight:700;"><b>End Date :</b>  ' . date("d-M-y", strtotime($summary_details[0]->end_date)) . '</h3>
       <h3 style="font-weight:700;"><b>Summary :</b></h3>
        <p>' . strip_tags($summary_details[0]->summary) . '</p>




  ';

            PDF::writeHTML($html, false, false, true, false, '');

            PDF::Output('HU-' . $summary_details[0]->emp_id . '.pdf', 'I');
        } elseif ($type == 'conference') {

            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('ORIC');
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

            //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
            $userutl = public_path('assets/images/payslip-logo.jpg');


            //$userutl="payslip-logo.jpg";
            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);
            // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
            //
            //        $image_file = 'images/Footerimage.jpg';


            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            // PDF::setCellHeightRatio(0.1);
            PDF::SetFont('times', '', 15);
            PDF::Text(66, 10, "A Project of Hamdard University");


            PDF::SetFont('times', '', 13);
            //        PDF::line(70,24,130,24);
            PDF::Text(90, 18, "ORIC");

            PDF::SetFont('times', '', 10);
            //            PDF::line(62,30,138,30);
            PDF::Text(5, 5, "Date: " . date('d-M-y', strtotime($summary_details[0]->created_at))  . "   ");


            $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 38, 205, 38, $style1);

            $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 44, 205, 44, $style2);

            $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 50, 205, 50, $style3);

            $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(33, 32, 33, 57, $style4);

            $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(125, 44, 125, 57, $style5);

            $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(140, 44, 140, 57, $style6);

            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(175,44,175,57,$style7);

            //        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(194,32,194,57,$workhr);


            //        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0,0,0));
            //        PDF::line(165,32,165,57,$style7);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 33, "ID                             " .  $summary_details[0]->emp_id . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 33, "Project :    " .  $summary_details[0]->project . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 39, "Name                       " . $summary_details[0]->emp_name . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(140, 39, "Faculty :   " . $summary_details[0]->faculties_short_code . "   ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 45, "Designation             " . $summary_details[0]->emp_desg . "  ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 51, "Department            " . $summary_details[0]->emp_dept . " ");


            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 45, "D.O.A");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 45, "  " .  isset($user_profile[0]->appointment_date)?date("d-M-y", strtotime($user_profile[0]->appointment_date)):'-'  . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 51, "Status");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 51, "  " . $user_profile[0]->emp_status . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(164, 33, " ");

            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(165, 39, "Current Balance");
            //
            //        PDF::SetFont('times','B', 10);
            //
            //        PDF::Text(167, 45, "CL          " );
            //
            //
            //        PDF::SetFont('times','B', 10);
            //
            //
            //        PDF::Text(167, 51, "EL          ");
            //
            //        PDF::Text(188, 51, "          8 ");
            //
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 40, "Work");
            //        PDF::SetFont('times','B', 10);
            //        PDF::Text(194, 45, "Hour");

            PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
            PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

            PDF::SetFont('times', 'B', 20);
            PDF::Text(65, 60, "Research Type : " . strtoupper($summary_details[0]->research_type) . " ");
            $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(65, 69, 167, 69, $Research);

            PDF::SetFont('times', 'B', 15);
            PDF::Text(88, 70, "Attributes");

            //        PDF::SetFont('times','B', 15);
            PDF::Text(5, 78, "");


            PDF::SetFont('times', 'R', 10);
            $html = '
    <h3 style="font-weight:700;"><b>Conference Title :</b></h3>
    <p>' . $summary_details[0]->title . '</p>
    <h3 style="font-weight:700;"><b>Venue Name :</b></h3>
    <p>' . $summary_details[0]->venue . '</p>

      <h3 style="font-weight:700;"><b>Fund Request :</b>  ' . number_format($summary_details[0]->fund_req) . '</h3>
      <h3 style="font-weight:700;"><b>Start Date :</b>  ' . date("d-M-y", strtotime($summary_details[0]->start_date)) . '</h3>

       <h3 style="font-weight:700;"><b>Summary :</b></h3>
        <p>' . strip_tags($summary_details[0]->summary) . '</p>

  ';

            PDF::writeHTML($html, false, false, true, false, '');


            //        PDF::SetFont('times','', 9);
            //        $tbl = '
            //                <table cellspacing="0" cellpadding="3" border="1">
            //                        <tr>
            //                        <th width="40px"  align="center"><strong>S.No</strong></th>
            //                        <th width="90px"  align="center"><strong>Day</strong></th>
            //                        <th width="90px"  align="center"><strong>Date</strong></th>
            //                        <th width="90px"  align="center"><strong>In Time</strong></th>
            //                        <th width="90px"  align="center"><strong>Out Time</strong></th>
            //                         <th width="80px"  align="center"><strong>Work Hr</strong></th>
            //                        <th width="100px"  align="center"><strong>Roster Time</strong></th>
            //                        <th width="130px"  align="center"><strong>Attendance Status</strong></th>
            //                        </tr>';
            //        $totalw = 0;
            ////        foreach ($last_month_att as $key => $val) {
            //
            //            $tbl .= '<tr  style="text-align: left;">';
            //            $tbl .= '<td align="center">1</td>';
            //            $tbl .= '<td align="center"></td>';
            //            $tbl .= '<td align="center"></td>';
            //            $tbl .= ' <td align="center"></td>';
            //            $tbl .= ' <td align="center"></td>';
            //
            //
            //            $tbl .= ' <td align="center">23</td>';
            //            $tbl .= '<td align="center">23</td>';
            //
            //
            //
            //
            ////                if($preDateChk->attendance_status== 'Absent' && $nextDateChk->attendance_status == 'Absent') {
            ////                    $tbl .= '<td align="center">Absent</td>';
            ////                } else {
            ////                    $tbl .= '<td align="center">r</td>';
            ////                }
            ////
            ////            } else {
            ////                $tbl .= '<td align="center">p</td>';
            ////            }
            //
            //
            //
            //            $tbl .= '</tr>';
            ////        }


            //        $tbl .= '<tr>';
            //        $tbl .= '<td align="center"></td>';
            //        $tbl .= '<td align="center"><strong>Days Off</strong></td>';
            //        $tbl .= '<td align="center"><strong>7</strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong>Total Work Hr</strong></td>';
            //        $tbl .= '<td align="center"><strong>6</strong></td>';
            //        $tbl .= '<td align="center"><strong>Present Days</strong></td>';
            //        $tbl .= '<td align="center"><strong>5</strong></td>';
            //
            //        $tbl .='</tr>';
            //        $tbl .= '<tr>';
            //        $tbl .= '<td align="center"></td>';
            //        $tbl .= '<td align="center"><strong>Casual Leaves</strong></td>';
            //        $tbl .= '<td align="center"><strong>4</strong></td>';
            //        $tbl .= '<td align="center"><strong>Earned Leaves</strong></td>';
            //        $tbl .= '<td align="center"><strong>3</strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong>Absent Days</strong></td>';
            //        //$tbl .= '<td align="center"><strong>'.$absent[0]->absent.'</strong></td>';
            //        $tbl .= '<td align="center"><strong>2</strong></td>';
            //
            //        $tbl .='</tr>';
            //
            //
            //
            //        $tbl .= '<tr>';
            //        $tbl .= '<td align="center"></td>';
            //        $tbl .= '<td align="center"><strong>Short Leave</strong></td>';
            //        $tbl .= '<td align="center"><strong>2</strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong>Holidays</strong></td>';
            //        $tbl .= '<td align="center"><strong>sds</strong></td>';
            //
            //        $tbl .='</tr>';
            //
            //        $tbl .= '</table>';


            //        PDF::SetXY(5, 60);
            //        PDF::writeHTML($tbl, true, false, false, false, '');


            PDF::Output('HU-' . $summary_details[0]->emp_id . '.pdf', 'I');
        }
    }

    public function allSubmissionDetails()
    {
        $all_summary_details = DB::select("select id,emp_id,emp_name,emp_desg,emp_dept,faculty,project,research_type,title,journal_name,
       fund_req,start_date,end_date,summary,venue,sub_committee_remarks,sub_committee_approval,main_committee_remarks,main_committee_approval,created_at,file_path from oric_new_submission order by id desc");
//dd($all_summary_details);
        return view('oric.all_submission_details')->with(['all_summary_details' => $all_summary_details]);
    }


    public function oricApproval(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        //dd($userprofile);
        $emp_id = $userprofile->emp_id;

        $check_authority = DB::table('oric_approval_hierarchy as oah')
            ->join('oric_new_submission as ons', 'ons.emp_id', '=', 'oah.emp_id')
            ->select('oah.emp_id', 'oah.level_id', 'oah.level_no', 'ons.emp_id', 'ons.id')
            ->where('oah.level_id', '=', $emp_id)
            ->where('oah.emp_id', '!=', $emp_id)
            ->orderByDesc('ons.id')
            ->get();
        //dd($check_authority);
        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "P";
            for ($level_no = 1; $level_no <= 4; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
                //dd($hod_team_leaves_level);
            }
            // dd($hod_team_leaves_level);
            return view('oric.approval_hierarchy')->with('hod_team_leaves', $hod_team_leaves_level);
        } else {
            return view('error_page.error_404');
        }
    }

    public function get_approval_authority($emp_id, $level)
    {
        $sql = "select authority from oric_approval_hierarchy_view
                where emp_id=$emp_id and level_no=$level";

        $sql = DB::select($sql);

        if (!empty($sql)) {
            return $sql[0]->authority;
        } else {
            return "NA";
        }
    }



    public function getPendingLeavesToHod($emp_id, $level, $status = "P")
    {
        $currentYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->startOfYear())));
        //dd($currentYear);
        if ($level != 1) {
            $previous_level = "ons.level" . ($level - 1);
            $current_level = "ons.level" . $level;

            $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select(
                    'ons.id',
                    'ons.hurc_no',
                    'ons.emp_id',
                    'ons.emp_name',
                    'ons.emp_desg',
                    'ons.emp_dept',
                    'ons.faculty',
                    'ons.project',
                    'ons.created_at',
                    'ons.research_type',
                    'ons.title',
                    'ons.venue',
                    'ons.fund_req',
                    'ons.start_date',
                    'ons.end_date',
                    'ons.summary',
                    'ons.file_path',
                    'ons.journal_name',
                    'ons.type_character',
                    'ons.level1',
                    'ons.level1_remarks',
                    'ons.level1_approval_date',
                    'ons.level2',
                    'ons.level2_remarks',
                    'ons.level2_approval_date',
                    'ons.level3',
                    'ons.level3_remarks',
                    'ons.level3_approval_date',
                    'ons.level4',
                    'ons.level4_remarks',
                    'ons.level4_approval_date'
                )
                ->where('oah.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where($current_level, '=', $status)
                ->where('oah.level_no', '=', $level)
                ->where('ons.hurc_no', '>=', 41)

               // ->where('ons.level4', '=', 'P')
                 ->where('ons.created_at', '>=', $currentYear)
                ->get();

            //dd($hod_team_leaves_level);


            return $hod_team_leaves_level;
        } else if ($level == 1) {

            $current_level = "ons.level" . $level;
            $hod_team_leaves_level_1 = collect([]);
            $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select(
                    'ons.id',
                    'ons.hurc_no',
                    'ons.emp_id',
                    'ons.emp_name',
                    'ons.emp_desg',
                    'ons.emp_dept',
                    'ons.faculty',
                    'ons.project',
                    'ons.created_at',
                    'ons.research_type',
                    'ons.title',
                    'ons.venue',
                    'ons.fund_req',
                    'ons.start_date',
                    'ons.end_date',
                    'ons.summary',
                    'ons.file_path',
                    'ons.level1',
                    'ons.level1_remarks',
                    'ons.level1_approval_date',
                    'ons.level2',
                    'ons.level2_remarks',
                    'ons.level2_approval_date',
                    'ons.level3',
                    'ons.level3_remarks',
                    'ons.level3_approval_date',
                    'ons.level4',
                    'ons.level4_remarks',
                    'ons.level4_approval_date',
                    'oah.level_no'
                )
                ->where('oah.level_id', '=', $emp_id)
                ->where($current_level, '=', $status)
                ->where('oah.level_no', '=', $level)
                //->where('oah.level_no', '=', $current_level)
                ->where('ons.created_at', '>=', $currentYear)
                ->get();
            foreach ($hod_team_leaves_level as $key => $value) {
                if ($value->level_no == 1) {
                    $hod_team_leaves_level_1[$key] = $value;
                }
            }
            return $hod_team_leaves_level_1;
        }
    }

    public function oricApprovalStatusUpdate(Request $request)
    {
        $input = $request->all();

        $userId = $input['emp_id'];
        $id = $input['id'];
        $status = $input['status'];
        $remarks = $input['remarks'];

        $checkStatusLevel1 = DB::table('oric_new_submission')
            ->select('emp_id', 'level1', 'level2', 'level3', 'level4')
            ->where('id', '=', $id)
            ->first();
        $emp_hierarchy_level = DB::table('oric_approval_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $userId)
            ->count();

        if ($checkStatusLevel1->level1 == "P") {
            $level_no = 1;
            $post['LEVEL1'] = $status;

            if ($status == "R") {
                $post['STATUS'] = 'R';
            }

            if ($remarks == null) {
                $post['LEVEL1_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL1_REMARKS'] = $remarks;
            }
            $post['LEVEL1_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('oric_new_submission')
                ->where('id', $id)
                ->update($post);

            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
            //                    dd($record);
            //return $record;
            //                    return redirect('/oric/approval')->with('status', $record);

            if ($level_no == $emp_hierarchy_level) {
                $checkCurrentStatusLevel = DB::table('oric_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3', 'level4')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level1 == "R") {
                    DB::table('oric_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }
            }

            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
            //                    dd($record);
            //return $record;
            //return redirect('/oric/approval')->with('status', $record);
            return redirect()->back()->with('status', $record);
        } elseif ($checkStatusLevel1->level2 == "P") {
            //                    dd($checkStatusLevel1->level2);
            $level_no = 2;
            //                    dd($level_no);
            $post['LEVEL2'] = $status;
            //                    dd($post);
            if ($status == "R") {
                $post['STATUS'] = 'R';
            }
            //                    dd($post['STATUS']);

            if ($remarks == null) {
                $post['LEVEL2_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL2_REMARKS'] = $remarks;
            }
            //                    dd($post);
            $post['LEVEL2_APPROVAL_DATE'] = date('Y-m-d');
            //                    dd($post);
            $query = DB::table('oric_new_submission')
                ->where('id', $id)
                ->update($post);
            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
            //                        dd($record);
            //return $record;
            return redirect()->back()->with('status', $record);
            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('oric_new_submission')
                ->select('*')
                ->where('id', $id)
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('oric_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level2 == "R") {
                    DB::table('oric_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }

                if ($query) {
                    $record = "Status updated successfully";
                } else {
                    $record = "Error updating status";
                }
                //                        dd($record);
                //return $record;
                return redirect()->back()->with('status', $record);
            }
        } elseif ($checkStatusLevel1->level3 == "P") {
            $level_no = 3;
            $post['LEVEL3'] = $status;

            if ($status == "R") {
                $post['STATUS'] = 'R';
            }

            if ($remarks == null) {
                $post['LEVEL3_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL3_REMARKS'] = $remarks;
            }
            $post['LEVEL3_APPROVAL_DATE'] = date('Y-m-d');

            $query = DB::table('oric_new_submission')
                ->where('id', $id)
                ->update($post);
            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }

            //return $record;
            return redirect()->back()->with('status', $record);

            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('oric_new_submission')
                ->select('*')
                ->where('id', $id)
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('oric_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level3 == "R") {
                    DB::table('oric_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }
            }

            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }

            //return $record;
            return redirect()->back()->with('status', $record);
        } elseif ($checkStatusLevel1->level4 == "P") {
            //                    dd($checkStatusLevel1->level2);
            $level_no = 2;
            //                    dd($level_no);
            $post['LEVEL4'] = $status;
            //                    dd($post);
            if ($status == "R") {
                $post['STATUS'] = 'R';
            }
            //                    dd($post['STATUS']);

            if ($remarks == null) {
                $post['LEVEL4_REMARKS'] = 'N/A';
            } else {
                $post['LEVEL4_REMARKS'] = $remarks;
            }
            //                    dd($post);
            $post['LEVEL4_APPROVAL_DATE'] = date('Y-m-d');
            //                    dd($post);
            $query = DB::table('oric_new_submission')
                ->where('id', $id)
                ->update($post);
            if ($query) {
                $record = "Status updated successfully";
            } else {
                $record = "Error updating status";
            }
            //                        dd($record);
            //return $record;
            return redirect()->back()->with('status', $record);
            //To Check The Employee Final Hierarchy Level
            $check_leave_status = DB::table('oric_new_submission')
                ->select('*')
                ->where('id', $id)
                ->first();

            if ($level_no == $emp_hierarchy_level) {

                $checkCurrentStatusLevel = DB::table('oric_new_submission')
                    ->select('emp_id', 'level1', 'level2', 'level3')
                    ->where('id', '=', $id)
                    ->first();

                if ($checkCurrentStatusLevel->level4 == "R") {
                    DB::table('oric_new_submission')
                        ->where('id', $id)
                        ->update(['status' => 'R']);
                }

                if ($query) {
                    $record = "Status updated successfully";
                } else {
                    $record = "Error updating status";
                }
                //                        dd($record);
                //return $record;
                return redirect()->back()->with('status', $record);
            }
        }
    }


    public function oricReporting(Request $request)
    {

        $approved = DB::select("select * from oric_new_submission where level4='A' order by created_at DESC");
        $publications = DB::select("select * from oric_new_submission where level4='A' and research_type='publication' order by created_at DESC");
        $projects = DB::select("select * from oric_new_submission where level4='A' and research_type='projects' order by created_at DESC");
        $conferences = DB::select("select * from oric_new_submission where level4='A' and research_type='conference' order by created_at DESC");
        $fest = DB::select("select * from oric_new_submission where level4='A' and research_type='FEST' order by created_at DESC");
        $fop = DB::select("select * from oric_new_submission where level4='A' and FACULTIES_SHORT_CODE='FOP' order by created_at DESC");
        $fem = DB::select("select * from oric_new_submission where level4='A' and FACULTIES_SHORT_CODE='FEM' order by created_at DESC");
        $fhms = DB::select("select * from oric_new_submission where level4='A' and FACULTIES_SHORT_CODE='FHMS' order by created_at DESC");
        $fssh = DB::select("select * from oric_new_submission where level4='A' and FACULTIES_SHORT_CODE='FSS&H' order by created_at DESC");
        $fms = DB::select("select * from oric_new_submission where level4='A' and FACULTIES_SHORT_CODE='FMS' order by created_at DESC");
        //dd($fhms);
        return view("oric.oric_reporting")->with([
            'approved' => $approved, 'publications' => $publications,
            'projects' => $projects, 'conferences' => $conferences, 'fest' => $fest, 'fop' => $fop, 'fem' => $fem, 'fhms' => $fhms,
            'fssh' => $fssh, 'fms' => $fms
        ]);
    }

    public function oricEditForm($id)
    {
        //dd($id);
        //$id=base64_decode($id);
        //dd($id);
        $project = DB::select("select * from projects where enable_flag='Y'");
        $desig = DB::select(" select * from emp_designation");
        $department = DB::select(" select * from DEPARTMENTS");
        $facility = DB::select(" select * from faculties");

        $data = DB::select("select id,emp_id,emp_name,emp_desg,emp_dept,faculty,project,research_type,title
       ,journal_name,fund_req,start_date,end_date,summary,venue,sub_committee_remarks,sub_committee_approval,main_committee_remarks,
       main_committee_approval,created_at,file_path,level1,level1_remarks,level1_approval_date,
       level2,level2_remarks,level2_approval_date,level3,level3_remarks,level3_approval_date,
       level4,level4_remarks,level4_approval_date,type_character,FACULTIES_SHORT_CODE from oric_new_submission where id='" . $id . "'");
        //dd($data);
        return view('oric.edit_form')->with([
            'project' => $project, 'desig' => $desig,
            'department' => $department, 'facility' => $facility, 'data' => $data[0]
        ]);
    }


    public function oricEditFormPost(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $id = $input['id'];
        $area = strip_tags($input['area']);
        $employee_id = $input['emp_id'];

        $start = (!is_null($input['start_date']) ? date("d/m/Y", strtotime($input['start_date'])) : null);

        $venue_name = (!is_null($input['venue_name'])) ? $input['venue_name'] : null;

        $end = (!is_null($input['end_date']) ? date("d/m/Y", strtotime($input['end_date'])) : null);
        //  dd($end);
        $created_date = date("Y-m-d h:i:s");

        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n-d-Y');
        $current_time = $mytime->format('n/d/Y H-i-s A');

        //dd($input);

        // =======================================================================================


        // GET OLD ATTACHMENTS
        $old_attachment = DB::table('oric_new_submission')->where('id', $id)->first();

        if (isset($old_attachment->file_path)) {
            foreach (json_decode($old_attachment->file_path) as $key => $value) {
                $oric_attachment[] = $value;
            }
        }
        // GET OLD ATTACHMENTS
        if ($request->hasfile('file')) {
            foreach ($request->file('file') as $file) {

                $file_extension = $file->extension();
                $filename = str_replace(' ', '_', $current_date . time() . rand(1, 999) . '-' . $employee_id . '.' . $file_extension);
                $destinationPath = public_path('/oric_data/oric_proposal_submission');
                $file->move($destinationPath, $filename);
                $oric_attachment[] = $filename;
            }
        }

        //  Attachments
        if (isset($oric_attachment)) {
            $filepath = json_encode($oric_attachment);
        } else {

            $filepath = [];
        }


        // Student Attachments---------------------


        //               if(isset($input['file'])) {
        //                   foreach ($input['file'] as $file){
        ////                $file = $request->file('file');
        //                       $file_extension = $file->extension();
        //                       $filename = str_replace(' ', '_', $current_date.time().rand(1,999).'-'.$employee_id.'.'.$file_extension);
        //                       $destinationPath = public_path('/oric_data/oric_proposal_submission');
        //                       //dd($destinationPath);
        //                       $file->move($destinationPath, $filename);
        //                       $files[] = $filename;
        //                   }
        //
        //               } else {
        //                   $filename='';
        //                   $file_extension='';
        //
        //               }
        //               if(!empty($files)){
        //
        //                   $filepath=$file->filename=json_encode($files);
        //               }else{
        //
        //                   $filepath='';
        //               }
        //           }


        $type_character = $input['type_character'];

        $summary = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($area));

        $data = DB::Statement("UPDATE oric_new_submission
        SET PROJECT ='" . $input['project'] . "', RESEARCH_TYPE = '" . $input['research_type'] . "', TITLE ='" . $input['title'] . "',
        FUND_REQ = '" . $input['fund_request_amt'] . "',START_DATE =TO_DATE('" . $start . "','dd/mm/yyyy'),
        END_DATE =TO_DATE('" . $end . "','dd/mm/yyyy'),SUMMARY ='" . $summary . "',CREATED_AT ='" . $created_date . "',
        FILE_PATH='" . $filepath . "',JOURNAL_NAME='" . $input['journal_name'] . "',VENUE='" . $venue_name . "',TYPE_CHARACTER='" . $type_character . "'
        WHERE id='" . $id . "'
        ");

        return redirect('/submission/list');
    }


    public function oricApprovalOld(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $check_authority = DB::table('oric_approval_hierarchy as oah')
            ->join('oric_new_submission as ons', 'ons.emp_id', '=', 'oah.emp_id')
            ->select('oah.emp_id', 'oah.level_id', 'oah.level_no', 'ons.emp_id', 'ons.id')
            ->where('oah.level_id', '=', $emp_id)
            ->where('oah.emp_id', '!=', $emp_id)
            ->orderByDesc('ons.id')
            ->get();
        //dd($check_authority);
        if (!empty($check_authority)) {

            $hod_team_leaves_level = collect([]);
            $status = "P";
            for ($level_no = 1; $level_no <= 4; $level_no++) {

                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->oricApprovalOldData($emp_id, $level_no, $status)); // Contains foo and bar.
                //dd($hod_team_leaves_level);
            }
            // dd($hod_team_leaves_level);
            return view('oric.old_data_oric_hod_list')->with('hod_team_leaves', $hod_team_leaves_level);
        } else {
            return view('error_page.error_404');
        }
    }


    public function oricApprovalOldData($emp_id, $level, $status = "P"){

            $currentYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->startOfYear())));
            //dd($currentYear);
            if ($level != 1) {
                $previous_level = "ons.level" . ($level - 1);
                $current_level = "ons.level" . $level;

                $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                    ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                    ->select(
                        'ons.id',
                        'ons.hurc_no',
                        'ons.emp_id',
                        'ons.emp_name',
                        'ons.emp_desg',
                        'ons.emp_dept',
                        'ons.faculty',
                        'ons.project',
                        'ons.created_at',
                        'ons.research_type',
                        'ons.title',
                        'ons.venue',
                        'ons.fund_req',
                        'ons.start_date',
                        'ons.end_date',
                        'ons.summary',
                        'ons.file_path',
                        'ons.journal_name',
                        'ons.type_character',
                        'ons.level1',
                        'ons.level1_remarks',
                        'ons.level1_approval_date',
                        'ons.level2',
                        'ons.level2_remarks',
                        'ons.level2_approval_date',
                        'ons.level3',
                        'ons.level3_remarks',
                        'ons.level3_approval_date',
                        'ons.level4',
                        'ons.level4_remarks',
                        'ons.level4_approval_date'
                    )
                    ->where('oah.level_id', '=', $emp_id)
                    ->where($previous_level, '=', "A")
                    ->where('oah.level_no', '=', $level)
                    ->where('ons.level4', '=', 'P')
                    ->where('ons.created_at', '<=', $currentYear)
                    ->get();

                //dd($hod_team_leaves_level);

                return $hod_team_leaves_level;
            } else if ($level == 1) {

                //$current_level = "oah.level" . $level;
                $hod_team_leaves_level_1 = collect([]);
                $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                    ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                    ->select(
                        'ons.id',
                        'ons.hurc_no',
                        'ons.emp_id',
                        'ons.emp_name',
                        'ons.emp_desg',
                        'ons.emp_dept',
                        'ons.faculty',
                        'ons.project',
                        'ons.created_at',
                        'ons.research_type',
                        'ons.title',
                        'ons.venue',
                        'ons.fund_req',
                        'ons.start_date',
                        'ons.end_date',
                        'ons.summary',
                        'ons.file_path',
                        'ons.level1',
                        'ons.level1_remarks',
                        'ons.level1_approval_date',
                        'ons.level2',
                        'ons.level2_remarks',
                        'ons.level2_approval_date',
                        'ons.level3',
                        'ons.level3_remarks',
                        'ons.level3_approval_date',
                        'ons.level4',
                        'ons.level4_remarks',
                        'ons.level4_approval_date',
                        'oah.level_no'
                    )
                    ->where('oah.level_id', '=', $emp_id)
                    ->where('oah.level_no', '=', $level)
                    //->where('oah.level_no', '=', $current_level)
                    ->where('ons.created_at', '<=', $currentYear)
                    ->get();
                foreach ($hod_team_leaves_level as $key => $value) {
                    if ($value->level_no == 1) {
                        $hod_team_leaves_level_1[$key] = $value;
                    }
                }
                return $hod_team_leaves_level_1;
            }
        }




        public function oricApprovedDataHod(Request $request){

                $userprofile = $request->session()->get('userinfo');
                $emp_id = $userprofile->emp_id;

                $check_authority = DB::table('oric_approval_hierarchy as oah')
                    ->join('oric_new_submission as ons', 'ons.emp_id', '=', 'oah.emp_id')
                    ->select('oah.emp_id', 'oah.level_id', 'oah.level_no', 'ons.emp_id', 'ons.id')
                    ->where('oah.level_id', '=', $emp_id)
                    ->where('oah.emp_id', '!=', $emp_id)
                    ->orderByDesc('ons.id')
                    ->get();
                //dd($check_authority);
                if (!empty($check_authority)) {

                    $hod_team_leaves_level = collect([]);
                    $status = "A";
                    for ($level_no = 1; $level_no <= 4; $level_no++) {

                        $hod_team_leaves_level = $hod_team_leaves_level->merge($this->oricApprovalOldData($emp_id, $level_no, $status)); // Contains foo and bar.
                        //dd($hod_team_leaves_level);
                    }
                    // dd($hod_team_leaves_level);
                    return view('oric.all_oric_approved_data_hod')->with('hod_team_leaves', $hod_team_leaves_level);
                } else {
                    return view('error_page.error_404');
                }
        }

        public function oricApprovelPendingData(Request $request){

         //dd($request->category);
                $userprofile = $request->session()->get('userinfo');
                $emp_id = $userprofile->emp_id;
            $category=$request->category;
                $check_authority = DB::table('oric_approval_hierarchy as oah')
                    ->join('oric_new_submission as ons', 'ons.emp_id', '=', 'oah.emp_id')
                    ->select('oah.emp_id', 'oah.level_id', 'oah.level_no', 'ons.emp_id', 'ons.id')
                    ->where('oah.level_id', '=', $emp_id)
                    ->where('oah.emp_id', '!=', $emp_id)

                    ->orderByDesc('ons.id')
                    ->get();
                //dd($check_authority);
                if (!empty($check_authority)) {

                    $hod_team_leaves_level = collect([]);
                    $status = "P";
                    for ($level_no = 1; $level_no <= 4; $level_no++) {

                        $hod_team_leaves_level = $hod_team_leaves_level->merge($this->oricApprovalCategoryWise($emp_id, $level_no, $status,$category)); // Contains foo and bar.
                        //dd($hod_team_leaves_level);
                    }
                    // dd($hod_team_leaves_level);
                    return view('oric.oric_data_category_wise')->with('hod_team_leaves', $hod_team_leaves_level);
                } else {
                    return view('error_page.error_404');
                }

        }

    public function oricApprovalCategoryWise($emp_id, $level, $status = "P",$category){

        $currentYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->startOfYear())));
        //dd($currentYear);
        if ($level != 1) {
            $previous_level = "ons.level" . ($level - 1);
            $current_level = "ons.level" . $level;

            $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select(
                    'ons.id',
                    'ons.emp_id',
                    'ons.emp_name',
                    'ons.emp_desg',
                    'ons.emp_dept',
                    'ons.faculty',
                    'ons.project',
                    'ons.created_at',
                    'ons.research_type',
                    'ons.title',
                    'ons.venue',
                    'ons.fund_req',
                    'ons.start_date',
                    'ons.end_date',
                    'ons.summary',
                    'ons.file_path',
                    'ons.journal_name',
                    'ons.type_character',
                    'ons.level1',
                    'ons.level1_remarks',
                    'ons.level1_approval_date',
                    'ons.level2',
                    'ons.level2_remarks',
                    'ons.level2_approval_date',
                    'ons.level3',
                    'ons.level3_remarks',
                    'ons.level3_approval_date',
                    'ons.level4',
                    'ons.level4_remarks',
                    'ons.level4_approval_date'
                )
                ->where('oah.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where($current_level, '=', $status)
                ->where('oah.level_no', '=', $level)

                ->where('ons.created_at', '>=', $currentYear)
                ->where('ons.research_type', '=', $category)
                ->get();



            //dd($hod_team_leaves_level);

            return $hod_team_leaves_level;
        } else if ($level == 1) {

            $current_level = "ons.level" . $level;
            $hod_team_leaves_level_1 = collect([]);
            $hod_team_leaves_level = DB::table('oric_new_submission as ons')
                ->join('oric_approval_hierarchy as oah', 'ons.emp_id', '=', 'oah.emp_id')
                ->select(
                    'ons.id',
                    'ons.emp_id',
                    'ons.emp_name',
                    'ons.emp_desg',
                    'ons.emp_dept',
                    'ons.faculty',
                    'ons.project',
                    'ons.created_at',
                    'ons.research_type',
                    'ons.title',
                    'ons.venue',
                    'ons.fund_req',
                    'ons.start_date',
                    'ons.end_date',
                    'ons.summary',
                    'ons.file_path',
                    'ons.level1',
                    'ons.level1_remarks',
                    'ons.level1_approval_date',
                    'ons.level2',
                    'ons.level2_remarks',
                    'ons.level2_approval_date',
                    'ons.level3',
                    'ons.level3_remarks',
                    'ons.level3_approval_date',
                    'ons.level4',
                    'ons.level4_remarks',
                    'ons.level4_approval_date',
                    'oah.level_no'
                )
                ->where('oah.level_id', '=', $emp_id)
                ->where('oah.level_no', '=', $level)
                ->where('oah.level_no', '=', $current_level)
                ->where('ons.created_at', '>=', $currentYear)
                ->where('ons.research_type', '=', $category)
                ->get();
            foreach ($hod_team_leaves_level as $key => $value) {
                if ($value->level_no == 1) {
                    $hod_team_leaves_level_1[$key] = $value;
                }
            }
            return $hod_team_leaves_level_1;
        }
    }


}
