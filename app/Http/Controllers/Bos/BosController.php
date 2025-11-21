<?php

namespace App\Http\Controllers\Bos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class BosController extends Controller
{
    public function bosListing(Request $request){
        $user = $request->userinfo;

        $bos = DB::table('bos_agenda')
            ->select('bos_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'bos_agenda.created_by', '=', 'employees.emp_id')
            ->where('bos_agenda.created_by', $user->emp_id)
            ->orderBy('bos_agenda.created_at', 'ASC')
            ->distinct()
            ->get();

        return view('bos.bos_listing')->with(['bos'=>$bos]);
    }

    public function createBos(Request $request){
        $user = $request->userinfo;

        $emp_id = $user->emp_id;

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        //dd($departments);

        return view('bos.create_bos')->with(['userinfo'=>$user, 'departments'=>$departments]);
    }

    public function editBos(Request $request){
        $record_id = $request->id;
        $user = $request->userinfo;

        $emp_id = $user->emp_id;

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        $bos_agenda = DB::table('bos_agenda')->select('*')
            ->where('id', $record_id)
            ->first();

        return view('bos.edit_bos')->with(['userinfo'=>$user, 'departments'=>$departments, 'bos_agenda'=>$bos_agenda]);
    }

    public function createBosStore(Request $request){

        /*$query = DB::table('bos_agenda')->get();

        if(count($query) > 0){
            DB::table('bos_agenda')->update(['bos_status'=>'']);
        }*/

        $post['faculty_name'] = $request->input('faculty');
        $post['faculty_id'] = $request->input('faculty_id');
        $post['department'] = $request->input('department');
        $post['depart_id'] = $request->input('department_id');
        $post['bos_no'] = $request->input('bos_no');
        $post['date_of_bos'] = $request->input('bos_date');
        $post['created_by'] = $request->userinfo->emp_id;
        $post['project_id'] = $request->userinfo->project_id;
        $post['project_name'] = $request->userinfo->project;
        $post['top_desc'] = $request->input('bos_top_desc');

        DB::table('bos_agenda')->insert($post);

        return redirect('/create/bos/agenda/item');

    }

    public function editBosStore(Request $request){

        $request->validate([
            'bos_no'       => 'required|string|max:255',
            'bos_date'     => 'required|date',
            'bos_top_desc' => 'nullable|string',
            'bos_id'       => 'required|integer|exists:bos_agenda,id',
        ]);

        $post = [
            'bos_no'      => $request->input('bos_no'),
            'date_of_bos' => $request->input('bos_date'),
            'top_desc'    => $request->input('bos_top_desc'),
        ];

        $bos_id = $request->input('bos_id');
        DB::table('bos_agenda')->where('id', $bos_id)->update($post);

        return redirect('/bos/listing');

        /*$post['bos_no'] = $request->input('bos_no');
        $post['date_of_bos'] = $request->input('bos_date');
        $post['top_desc'] = $request->input('bos_top_desc');
        $bos_id = $request->input('bos_id');

        DB::table('bos_agenda')->where('id', $bos_id)->update($post);

        return redirect('/create/bos/agenda/item');*/

    }

    public function BOSAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
      $input=$request->all();

        /*$bos_agenda_items = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'employees.emp_name','bos_agenda.*')
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->join('bos_agenda', 'bos_agenda.id', '=', 'bos_agenda_items.bos_id')
            ->join('bos_agenda_documents', 'bos_agenda_documents.bos_id', '=', 'bos_agenda_items.bos_id')
            ->where('bos_agenda_items.bos_no',$input['agenda_no'])
            ->where('bos_agenda_items.final_item','Y')
            ->distinct()
            ->get();*/

        $items = DB::table('bos_agenda_items')
            ->select(
                'bos_agenda_items.id as item_id',
                'bos_agenda_items.bos_no',
                'bos_agenda_items.bos_agenda_item_no',
                'bos_agenda_items.description',
                'bos_agenda_items.final_item',
                'bos_agenda_items.created_at as item_created_at',
                'employees.emp_name',
                'bos_agenda.id as agenda_id',
                'bos_agenda.date_of_bos',
                'bos_agenda.department',
                'bos_agenda.faculty_name',
                'bos_agenda.project_name',
                'bos_agenda.bos_status',
                'bos_agenda.top_desc',
                'bos_agenda.faculty_id',
            )
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->join('bos_agenda', 'bos_agenda.id', '=', 'bos_agenda_items.bos_id')
            ->where('bos_agenda_items.bos_no', $input['agenda_no'])
            ->where('bos_agenda_items.final_item', 'Y')
            ->get();

        $documents = DB::table('bos_agenda_documents')
            ->where('bos_no', $input['agenda_no'])
            ->get()
            ->groupBy('bos_agenda_item_no');

        // Attach documents to each item
        $items->transform(function ($item) use ($documents) {
            $item->documents = $documents[$item->bos_agenda_item_no] ?? collect();
            return $item;
        });

        if(count($items)==0){
            return redirect('/bos/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$items[0]->faculty_id."'");

        /*$documents = DB::table('bos_agenda_documents')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');*/

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOS Agenda Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        PDF::line(85, 24, 125, 24);
        PDF::Text(85, 18, "BOS Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, "".$faculty[0]->faculty."");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "AGENDA OF THE ".$items[0]->bos_no."TH BOARD OF STUDIES MEETING");
        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(75, 45, "".$items[0]->department." ");



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 35, 205, 35, $style1);

//        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 44, 194, 44, $style2);
//
//        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 50, 205, 50, $style3);
//
//        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(33, 32, 33, 57, $style4);
//
//        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(125, 44, 125, 57, $style5);
//
//        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(140, 44, 140, 57, $style6);
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(175, 44, 175, 57, $style7);
//
//        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(194, 32, 194, 57, $workhr);
//
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(165, 32, 165, 57, $style7);


//        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
//
        PDF::SetFont('times', '', 10);
        $tbl = '';
            $tbl .= $items[0]->top_desc;

        $tbl .= ' <ol>';
foreach ($items as $key => $val){
    //dd($val->documents);

    $title_split = explode("-", $val->bos_agenda_item_no);
    $itemNo = array_reverse($title_split)[0];

        $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->bos_agenda_item_no.'</u></h3></li>';
        $tbl .= ' <p>'.htmlspecialchars_decode(strip_tags($val->description)).' </p>';
        $tbl .= ' <ul style="margin: 0px;height: 0px;">';

        foreach ($val->documents as $doc){
            $tbl .= ' <li>Annex '. $itemNo . ' ** ' . $doc->document.'</li>';
        }

        $tbl .= ' </ul>';

}
        $tbl .= ' </ol>';
//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('BOS_Agenda.pdf', 'I');

    }


    public function BOSMOMReport(Request $request){

        $userprofile = $request->session()->get('userinfo');

        $input=$request->all();

        $bos_agenda_items = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'employees.emp_name','bos_agenda.*')
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->join('bos_agenda', 'bos_agenda.bos_no', '=', 'bos_agenda_items.bos_no')
            ->where('bos_agenda_items.bos_no',$input['agenda_no'])
            ->where('bos_agenda_items.final_item','Y')
            ->get();

        if(count($bos_agenda_items)==0){
            return redirect('/bos/agenda/item/listing/fetch')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$bos_agenda_items[0]->faculty_id."'");

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOS MOM Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        PDF::line(90, 24, 128, 24);
        PDF::Text(90, 18, "BOS MOM Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, "".$faculty[0]->faculty."");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "MINUTES OF THE ".$bos_agenda_items[0]->bos_no."TH BOARD OF STUDIES MEETING");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(75, 45, "".$bos_agenda_items[0]->department." ");



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 35, 205, 35, $style1);

//        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 44, 194, 44, $style2);
//
//        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 50, 205, 50, $style3);
//
//        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(33, 32, 33, 57, $style4);
//
//        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(125, 44, 125, 57, $style5);
//
//        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(140, 44, 140, 57, $style6);
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(175, 44, 175, 57, $style7);
//
//        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(194, 32, 194, 57, $workhr);
//
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(165, 32, 165, 57, $style7);


//        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
//
        PDF::SetFont('times', '', 10);
        $tbl = '';
        $tbl .= ' <p>The Board of Studies (BoS) meeting was held on '.date('d, F Y',strtotime($bos_agenda_items[0]->date_of_bos)).' at the Chair BME
Office, FEST, Hamdard University Main Campus, Karachi. The meeting was started with the
recitation of verses from the Holy Quran by Engr. Dr. Muhammad Faris, Assistant Professor and
Program In-Charge BME. Engr. Prof. Dr. Tariq Javid, Chairman BME and Convener of the
meeting welcomed the members and thanked them for attending the meeting in hybrid mode. Then
the agenda items were presented by Dr. Faris, Secretary BoS and discussed as follows. </p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';

        foreach ($bos_agenda_items as $key => $val) {
            $tbl .= '<li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->bos_agenda_item_no.': </u></h3></li>';
            $tbl .= '<p>'.htmlspecialchars_decode(strip_tags($val->description)).'</p>';
        }
            $tbl .= '</ol>';


//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('BOS_MOM.pdf', 'I');
    }



    public function BOFAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $bof_agenda_items = DB::table('bof_agenda_item')
            ->select('bof_agenda_item.*', 'employees.emp_name','bof_agenda.*')
            ->join('employees', 'bof_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('bof_agenda', 'bof_agenda.bof_no', '=', 'bof_agenda_item.bof_no')
            ->where('bof_agenda_item.bof_no',$input['agenda_no'])
            ->where('bof_agenda_item.final_item','Y')
            ->get();

        if(count($bof_agenda_items)==0){
            return redirect('/bof/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$bof_agenda_items[0]->faculty_id."'");

        $documents = DB::table('bof_agenda_documents')
            ->select('bof_agenda_item_no', 'document')
            ->get()
            ->groupBy('bof_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOF Agenda Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        PDF::line(85, 24, 125, 24);
        PDF::Text(85, 18, "BOF Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, $faculty[0]->faculty);

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "AGENDA OF THE ".$bof_agenda_items[0]->bof_no."TH BOARD OF STUDIES MEETING");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(60, 45, $bof_agenda_items[0]->department);



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 35, 205, 35, $style1);

//        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 44, 194, 44, $style2);
//
//        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 50, 205, 50, $style3);
//
//        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(33, 32, 33, 57, $style4);
//
//        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(125, 44, 125, 57, $style5);
//
//        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(140, 44, 140, 57, $style6);
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(175, 44, 175, 57, $style7);
//
//        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(194, 32, 194, 57, $workhr);
//
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(165, 32, 165, 57, $style7);


//        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
//
        PDF::SetFont('times', '', 10);
        $tbl = '';
        $tbl .= ' <p>The Board of Studies (BoS) meeting will be held on '.date('d, F Y',strtotime($bof_agenda_items[0]->date_of_bof)).' at the Chair
BME Office, FEST, Hamdard University Main Campus, Karachi. The following agenda
points will be discussed in the meeting. </p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($bof_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->bof_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.htmlspecialchars_decode(strip_tags($val->description)).'</p>';
        }
        $tbl .= ' </ol>';


//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('BOF_Agenda.pdf', 'I');

    }


    public function BOFMOMReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $bof_agenda_items = DB::table('bof_agenda_item')
            ->select('bof_agenda_item.*', 'employees.emp_name','bof_agenda.*')
            ->join('employees', 'bof_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('bof_agenda', 'bof_agenda.bof_no', '=', 'bof_agenda_item.bof_no')
            ->where('bof_agenda_item.bof_no',$input['agenda_no'])
            ->where('bof_agenda_item.final_item','Y')
            ->get();

        if(count($bof_agenda_items)==0){
            return redirect('/bof/agenda/item/listing/fetch')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$bof_agenda_items[0]->faculty_id."'");


        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOF MOM Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        PDF::line(90, 24, 128, 24);
        PDF::Text(90, 18, "BOF MOM Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, $faculty[0]->faculty);

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "MINUTES OF THE ".$bof_agenda_items[0]->bof_no."TH BOARD OF FACULTY MEETING");
        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(60, 45, "Department of Biomedical Engineering ");



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 35, 205, 35, $style1);



        PDF::SetFont('times', '', 10);
        $tbl = '';
        $tbl .= ' <p>'.$bof_agenda_items[0]->bof_no.' meeting of BoF was held on '.date('d, F Y',strtotime($bof_agenda_items[0]->date_of_bof)).', at FEST Conference Room,
Hamdard University Karachi. After the recitation of Holy Quran, the Chair welcomed all the members.</p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($bof_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->bof_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.htmlspecialchars_decode(strip_tags($val->description)).'</p>';
        }
        $tbl .= ' </ol>';


//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('BOF_MOM.pdf', 'I');
    }















    public function bosAgendaItemListing(Request $request){
        $user = $request->userinfo;
        /*$bos_agenda_item = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'employees.emp_name as emp_name')
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->distinct()
            ->get();

        $bos_agenda_documents = DB::table('bos_agenda_documents')->

        dd($bos_agenda_item);*/
            $bos_agenda_no=DB::select("select bos_no from bos_agenda where created_by = '".$user->emp_id."' ");
            //dd($bos_agenda_no);

        $bos_agenda_items = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'employees.emp_name')
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->where('bos_agenda_items.created_by', $user->emp_id)
            ->orderBy('bos_agenda_items.created_at','asc')
            ->get();

        $documents = DB::table('bos_agenda_documents')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');

        $item_listing = '';

        /*foreach ($bos_agenda_items as $key => $item) {

            $item->documents = $documents->get($item->bos_agenda_item_no) ?? [];

            $item_listing .= "<tr>
                                <td>".++$key."</td>
                                <td>".$item->bos_no."</td>
                                <td>".$item->bos_agenda_item_no."</td>
                                <td>".strip_tags($item->description)."</td>
                                <td>".$item->emp_name." - (".$item->created_by.")</td>
                                <td>".date('d M, Y',strtotime($item->created_at))."</td>
                            </tr>";
        }*/


        return view('bos.agenda.bos_agenda_listing')->with(['bos_agenda_item'=>$bos_agenda_items,'bos_agenda_no'=>$bos_agenda_no, 'documents'=>$documents]);
    }




    public function bosAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;
        $bos_agenda_no=DB::select("select bos_no from bos_agenda where created_by = '$emp_id'");
        $bos_mom_items = DB::table('bos_minute_of_meeting')
            ->select('bos_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'bos_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('bos_minute_of_meeting_document')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');

        $bos = DB::table('bos_agenda')
            ->select('*')
            ->where('bos_status', 'Active')
            ->where('created_by', $emp_id)
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        $departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        return view('bos.mom.bos_fetch_agenda_listing')->with(['bos_mom_item'=>$bos_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'departments'=>$departments, 'bos'=>$bos,'bos_agenda_no'=>$bos_agenda_no]);
    }


    public function bosMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $bos_mom_items = DB::table('bos_minute_of_meeting')
            ->select('bos_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'bos_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('bos_minute_of_meeting_document')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');

        $bos = DB::table('bos_agenda')
            ->select('*')
            ->where('bos_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        $departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        return view('bos.mom.bos_mom_listing')->with(['bos_mom_item'=>$bos_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'departments'=>$departments, 'bos'=>$bos]);
    }

    public function bosAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        $department_id = $request->input('department_id');
        $bos_no = $request->input('bos_no');

        $getBosAgendaItems = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'employees.emp_name')
            ->join('employees', 'bos_agenda_items.created_by', '=', 'employees.emp_id')
            ->where('bos_agenda_items.bos_no',$bos_no)
            ->where('bos_agenda_items.final_item','Y')
            ->orderBy('bos_agenda_items.bos_agenda_item_no', 'ASC')
            ->get();

        $getBosAgendaItemsDocuments = DB::table('bos_agenda_documents')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');


        $getBosMomItemsDocuments = DB::table('bos_minute_of_meeting_document')
            ->select('bos_agenda_item_no', 'document')
            ->get()
            ->groupBy('bos_agenda_item_no');

        $response = '';

        foreach($getBosAgendaItems as $key => $item){
            $item->documents = $getBosAgendaItemsDocuments->get($item->bos_agenda_item_no) ?? [];
            $item->document = $getBosMomItemsDocuments->get($item->bos_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->bos_no.'</td>
                                <td>'.$item->bos_agenda_item_no.'</td>
                                <td>'.htmlspecialchars_decode(strip_tags($item->description)).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/bos_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/bos_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-bos-mom-item').'" method="POST" target="_blank">';
                          $response .= csrf_field();
            $response .= '<input type="hidden" name="bos_no" id="bos_no" value="'.$item->bos_no.'">
                                    <input type="hidden" name="bos_agenda_id" id="bos_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="bos_agenda_item_no" id="bos_agenda_item_no" value="'.$item->bos_agenda_item_no.'">
                                    <input type="hidden" name="bos_agenda_item_desc" id="bos_agenda_item_desc" value="'.htmlspecialchars_decode(strip_tags($item->description)).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }

    public function createBosAgendaItem(Request $request){

        $emp_id = $request->userinfo->emp_id;
        $query = DB::table('bos_agenda')
            ->select('*')
            ->where('bos_status','Active')
            ->where('created_by', $emp_id)
            ->first();

        $agenda_item = DB::table('bos_agenda_items')->select('*')->where(['bos_id'=>$query->id])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = $query->faculty_name.'-BOS-'.str_replace(' ','-',$query->department).'-'.$query->bos_no.'.'.$agenda_item;
        $bos_no = $query->bos_no;
        $bos_id = $query->id;

        return view('bos.agenda.create_bos_agenda')->with(['item_no'=>$item_no, 'bos_no'=>$bos_no, 'bos_id'=>$bos_id]);
    }

    public function createBosAgendaItemStore(Request $request){

        $post['bos_agenda_item_no'] = $request->input('agenda_item_no');
        $post['bos_no'] = $request->input('bos_no');
        $post['bos_id'] = $request->input('bos_id');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;


        DB::table('bos_agenda_items')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['bos_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/bos_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['bos_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['bos_no'] = $request->input('bos_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('bos_agenda_documents')->insert($doc);
            }
        }

        return redirect('/bos/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }


    public function editBosAgendaItem(Request $request){

        $agenda_item = DB::table('bos_agenda_items')->select('*')->where('id',$request->id)->first();

        return view('bos.agenda.edit_bos_agenda')->with(['agenda_item'=>$agenda_item]);
    }


    public function editBosAgendaItemStore(Request $request){

        $post['bos_agenda_item_no'] = $request->input('agenda_item_no');
        $post['bos_no'] = $request->input('bos_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;
        $row_id = $request->row_id;

        DB::table('bos_agenda_items')->where('id',$row_id)->update($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['bos_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/bos_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['bos_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['bos_no'] = $request->input('bos_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('bos_agenda_documents')->insert($doc);
            }
        }

        return redirect('/bos/agenda/item/listing')->with(['status'=>'Item update successfully.']);

    }


    public function deleteBosAgendaItem(Request $request)
    {
        dd($request);

        DB::delete("delete from bos_agenda_items where id = '" . $request->offer_no . "' and rowid = '" . $request->rowId . "' ");
        return redirect()->back()->with('success', 'Papper Delete Successfully');
    }


    public function createBosMomItem(Request $request){
        $bos_no = $request->input('bos_no');
        $bos_agenda_id = $request->input('bos_agenda_id');
        $bos_agenda_item_no = $request->input('bos_agenda_item_no');
        $bos_agenda_item_desc = $request->input('bos_agenda_item_desc');

        /*$query = DB::table('bos_minute_of_meeting')->select('*')->where('bos_status','Active')->first();

        $agenda_item = DB::table('bos_agenda_items')->select('*')->where(['bos_no'=>$query->bos_no])->get();

        if(count($agenda_item) > 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = $query->faculty_name.'-BOS-'.str_replace(' ','-',$query->department).'-'.$query->bos_no.'.'.$agenda_item;
        $bos_no = $query->bos_no;*/

        return view('bos.mom.create_mom')->with(['bos_no'=>$bos_no, 'bos_agenda_id'=>$bos_agenda_id, 'bos_agenda_item_no'=>$bos_agenda_item_no, 'bos_agenda_item_desc'=>$bos_agenda_item_desc]);
    }


    public function createBosMomItemStore(Request $request){

        $post['bos_agenda_item_no'] = $request->input('agenda_item_no');
        $post['bos_no'] = $request->input('bos_no');
        $post['discussion'] = $request->input('bos_mom_item_discussion');
        $post['resolution'] = $request->input('bos_mom_item_resolution');
        $post['send_to_bof'] = $request->input('send_to_bof');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('bos_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('bos_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['bos_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/bos_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['bos_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['bos_no'] = $request->input('bos_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('bos_minute_of_meeting_document')->insert($doc);
            }

        }

        //return view('bos.mom.create_mom')->with(['status'=>'Item added successfully.']);
        return redirect('/bos/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);

    }


    public function bosFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('bos_agenda_items')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/bos/agenda/item/listing')->with(['status'=>'Record update successfully']);

    }


    public function createBosMomHF(Request $request){
        dd(2);
        $user = $request->userinfo;

        $emp_id = $user->emp_id;

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        //dd($departments);

        return view('bos.create_bos')->with(['userinfo'=>$user, 'departments'=>$departments]);
    }




    //BOF FUNCTIONS
    public function bofListing(Request $request){

        $user = $request->userinfo;

        $bof = DB::table('bof_agenda')
            ->select('bof_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'bof_agenda.created_by', '=', 'employees.emp_id')
            ->where('bof_agenda.created_by',$user->emp_id)
            ->distinct()
            ->get();

        return view('bof.bof_listing')->with(['bof'=>$bof]);
    }


    public function createBof(Request $request){
        $user = $request->userinfo;

        return view('bof.create_bof')->with(['userinfo'=>$user]);
    }

    public function createBofStore(Request $request){

        $query = DB::table('bof_agenda')->get();

        if(count($query) > 0){
            DB::table('bof_agenda')->update(['bof_status'=>'']);
        }

        $post['faculty_name'] = $request->input('faculty');
        $post['faculty_id'] = $request->input('faculty_id');
        //$post['department'] = $request->input('department');
        //$post['depart_id'] = $request->input('department_id');
        $post['bof_no'] = $request->input('bof_no');
        $post['date_of_bof'] = $request->input('bof_date');
        $post['created_by'] = $request->userinfo->emp_id;
        $post['project_id'] = $request->userinfo->project_id;
        $post['project_name'] = $request->userinfo->project;

        DB::table('bof_agenda')->insert($post);

        $getItemFromBOS = DB::table('bos_agenda_items')
            ->select('bos_agenda_items.*', 'bos_agenda.bos_status as bos_status', 'bos_minute_of_meeting.discussion', 'bos_minute_of_meeting.resolution')
            ->join('bos_agenda', 'bos_agenda_items.bos_no', '=', 'bos_agenda.bos_no')
            ->join('bos_minute_of_meeting', 'bos_agenda_items.bos_agenda_item_no', '=', 'bos_minute_of_meeting.bos_agenda_item_no')
            ->where('bos_agenda_items.final_item','Y')
            ->where('bos_agenda.bos_status','Active')
            ->where('bos_minute_of_meeting.send_to_bof','Yes')
            ->get();


        foreach ($getItemFromBOS as $item){

            $agenda_item = DB::table('bof_agenda_item')->select('*')->where(['bof_no'=>$post['bof_no']])->get();

            if(count($agenda_item) == 0){
                $agenda_item = 1;
            } else {
                $agenda_item = count($agenda_item)+1;
            }

            $item_no = $post['faculty_name'].'-BOF-'.$post['bof_no'].'.'.$agenda_item;

            $p['bof_agenda_item_no'] = $item_no;
            $p['bof_no'] = $request->input('bof_no');
            $p['description'] = $item->description;
            $p['created_by'] = $item->created_by;
            $p['bos_agenda_item_no'] = $item->bos_agenda_item_no;

            DB::table('bof_agenda_item')->insert($p);
        }

        return redirect('/create/bof/agenda/item');

    }

    public function bofAgendaItemListing( Request $request ){
        $user = $request->userinfo;

        $bof_agenda_item = DB::table('bof_agenda_item')
            ->select('bof_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'bof_agenda_item.created_by', '=', 'employees.emp_id')
            ->where('employees.faculty_id',$user->faculty_id)
            ->get();

        $documents = DB::table('bof_agenda_documents')
            ->select('bof_agenda_item_no', 'document')
            ->get()
            ->groupBy('bof_agenda_item_no');

        $bof_agenda_no=DB::select("select bof_no from bof_agenda");

        return view('bof.agenda.bof_agenda_listing')->with(['bof_agenda_item'=>$bof_agenda_item, 'documents'=>$documents, 'bof_agenda_no'=>$bof_agenda_no]);
    }


    public function bofAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;

        $bof_agenda_no=DB::select("select bof_no from bof_agenda");

        $bof_mom_items = DB::table('bof_minute_of_meeting')
            ->select('bof_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'bof_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('bof_minute_of_meeting_document')
            ->select('bof_agenda_item_no', 'document')
            ->get()
            ->groupBy('bof_agenda_item_no');

        $bof = DB::table('bof_agenda')
            ->select('*')
            ->where('bof_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('bof.mom.bof_fetch_agenda_listing')->with(['bof_mom_item'=>$bof_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'bof'=>$bof, 'bof_agenda_no'=>$bof_agenda_no]);
    }


    public function bofMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $bof_mom_items = DB::table('bof_minute_of_meeting')
            ->select('bof_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'bof_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('bof_minute_of_meeting_document')
            ->select('bof_mom_item_no', 'document')
            ->get()
            ->groupBy('bof_mom_item_no');

        $bof = DB::table('bof_agenda')
            ->select('*')
            ->where('bof_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('bof.mom.bof_mom_listing')->with(['bof_mom_item'=>$bof_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'bof'=>$bof]);
    }

    public function bofAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        //$department_id = $request->input('department_id');
        $bof_no = $request->input('bof_no');

        $getBofAgendaItems = DB::table('bof_agenda_item')
            ->select('bof_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'bof_agenda_item.created_by', '=', 'employees.emp_id')
            ->where('bof_agenda_item.bof_no',$bof_no)
            ->where('bof_agenda_item.final_item','Y')
            ->get();

        $getBofAgendaItemsDocuments = DB::table('bof_agenda_documents')
            ->select('bof_agenda_item_no', 'document')
            ->get()
            ->groupBy('bof_agenda_item_no');

        $getBofMomItemsDocuments = DB::table('bof_minute_of_meeting_document')
            ->select('bof_agenda_item_no', 'document')
            ->get()
            ->groupBy('bof_agenda_item_no');

        $response = '';

        foreach($getBofAgendaItems as $key => $item){
            $item->documents = $getBofAgendaItemsDocuments->get($item->bof_agenda_item_no) ?? [];
            $item->document = $getBofMomItemsDocuments->get($item->bof_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->bof_no.'</td>
                                <td>'.$item->bof_agenda_item_no.'</td>
                                <td>'.htmlspecialchars_decode(strip_tags($item->description)).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/bof_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/bof_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-bof-mom-item').'" method="POST" target="_blank">';
            $response .= csrf_field();
            $response .= '<input type="hidden" name="bof_no" id="bof_no" value="'.$item->bof_no.'">
                                    <input type="hidden" name="bof_agenda_id" id="bof_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="bof_agenda_item_no" id="bof_agenda_item_no" value="'.$item->bof_agenda_item_no.'">
                                    <input type="hidden" name="bof_agenda_item_desc" id="bof_agenda_item_desc" value="'.htmlspecialchars_decode(strip_tags($item->description)).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }

    public function createBofAgendaItem(){

        $query = DB::table('bof_agenda')->select('*')->where('bof_status','Active')->first();

        $agenda_item = DB::table('bof_agenda_item')->select('*')->where(['bof_no'=>$query->bof_no])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = $query->faculty_name.'-BOF-'.$query->bof_no.'.'.$agenda_item;
        $bof_no = $query->bof_no;

        return view('bof.agenda.create_bof_agenda')->with(['item_no'=>$item_no, 'bof_no'=>$bof_no]);
    }

    public function createBofAgendaItemStore(Request $request){

        $post['bof_agenda_item_no'] = $request->input('agenda_item_no');
        $post['bof_no'] = $request->input('bof_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('bof_agenda_item')->insert($post);

        if(isset($request->agenda_document)){
            $random_number = '';
            foreach ($request->agenda_document as $item){

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['bof_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/bof_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['bof_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['bof_no'] = $request->input('bof_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('bof_agenda_documents')->insert($doc);
            }
        }

        return redirect('/bof/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }


    public function createBofMomItem(Request $request){
        $bof_no = $request->input('bof_no');
        $bof_agenda_id = $request->input('bof_agenda_id');
        $bof_agenda_item_no = $request->input('bof_agenda_item_no');
        $bof_agenda_item_desc = $request->input('bof_agenda_item_desc');

        return view('bof.mom.create_mom')->with(['bof_no'=>$bof_no, 'bof_agenda_id'=>$bof_agenda_id, 'bof_agenda_item_no'=>$bof_agenda_item_no, 'bof_agenda_item_desc'=>$bof_agenda_item_desc]);
    }


    public function createBofMomItemStore(Request $request){

        $post['bof_agenda_item_no'] = $request->input('agenda_item_no');
        $post['bof_no'] = $request->input('bof_no');
        $post['discussion'] = $request->input('bof_mom_item_discussion');
        $post['resolution'] = $request->input('bof_mom_item_resolution');
        $post['send_to_acm'] = $request->input('send_to_acm');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('bof_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('bof_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['bof_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/bof_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['bof_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['bof_no'] = $request->input('bof_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('bof_minute_of_meeting_document')->insert($doc);
            }

        }

        return redirect('/bof/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);

    }


    public function bofFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('bof_agenda_item')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/bof/agenda/item/listing')->with(['status'=>'Record update successfully']);

    }





    //ACM FUNCTIONS
    public function acmListing(){

        $acm = DB::table('acm_agenda')
            ->select('acm_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'acm_agenda.created_by', '=', 'employees.emp_id')
            ->distinct()
            ->get();

        return view('acm.acm_listing')->with(['acm'=>$acm]);
    }


    public function createAcm(Request $request){
        $user = $request->userinfo;

        return view('acm.create_acm')->with(['userinfo'=>$user]);
    }

    public function createAcmStore(Request $request){

        $query = DB::table('acm_agenda')->get();

        if(count($query) > 0){
            DB::table('acm_agenda')->update(['acm_status'=>'']);
        }

        //$post['faculty_name'] = $request->input('faculty');
        //$post['faculty_id'] = $request->input('faculty_id');
        //$post['department'] = $request->input('department');
        //$post['depart_id'] = $request->input('department_id');
        $post['acm_no'] = $request->input('acm_no');
        $post['date_of_acm'] = $request->input('acm_date');
        $post['created_by'] = $request->userinfo->emp_id;
        //$post['project_id'] = $request->userinfo->project_id;
        //$post['project_name'] = $request->userinfo->project;

        DB::table('acm_agenda')->insert($post);


        $getItemFromBOF = DB::table('bof_agenda_item')
            ->select('bof_agenda_item.*', 'bof_agenda.bof_status as bof_status', 'bof_minute_of_meeting.discussion', 'bof_minute_of_meeting.resolution')
            ->join('bof_agenda', 'bof_agenda_item.bof_no', '=', 'bof_agenda.bof_no')
            ->join('bof_minute_of_meeting', 'bof_agenda_item.bof_agenda_item_no', '=', 'bof_minute_of_meeting.bof_agenda_item_no')
            ->where('bof_agenda_item.final_item','Y')
            ->where('bof_agenda.bof_status','Active')
            ->where('bof_minute_of_meeting.send_to_acm','Yes')
            ->get();


        foreach ($getItemFromBOF as $item){

            $agenda_item = DB::table('acm_agenda_item')->select('*')->where(['acm_no'=>$post['acm_no']])->get();

            if(count($agenda_item) == 0){
                $agenda_item = 1;
            } else {
                $agenda_item = count($agenda_item)+1;
            }

            $item_no = 'ACM-'.$post['acm_no'].'.'.$agenda_item;

            $p['acm_agenda_item_no'] = $item_no;
            $p['acm_no'] = $request->input('acm_no');
            $p['description'] = $item->description;
            $p['created_by'] = $item->created_by;
            $p['bof_agenda_item_no'] = $item->bof_agenda_item_no;

            DB::table('acm_agenda_item')->insert($p);
        }

        return redirect('/create/acm/agenda/item');

    }

    public function acmAgendaItemListing(){
        $acm_agenda_item = DB::table('acm_agenda_item')
            ->select('acm_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'acm_agenda_item.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('acm_agenda_documents')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $acm_agenda_no=DB::select("select acm_no from acm_agenda");


        return view('acm.agenda.acm_agenda_listing')->with(['acm_agenda_item'=>$acm_agenda_item, 'documents'=>$documents, 'acm_agenda_no'=>$acm_agenda_no]);
    }


    public function acmAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;

        $acm_agenda_no=DB::select("select acm_no from acm_agenda");

        $acm_mom_items = DB::table('acm_minute_of_meeting')
            ->select('acm_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'acm_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('acm_minute_of_meeting_document')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $acm = DB::table('acm_agenda')
            ->select('*')
            ->where('acm_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('acm.mom.acm_fetch_agenda_listing')->with(['acm_mom_item'=>$acm_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'acm'=>$acm, 'acm_agenda_no'=>$acm_agenda_no]);
    }


    public function acmMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $acm_mom_items = DB::table('acm_minute_of_meeting')
            ->select('acm_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'acm_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('acm_minute_of_meeting_document')
            ->select('acm_mom_item_no', 'document')
            ->get()
            ->groupBy('acm_mom_item_no');

        $acm = DB::table('acm_agenda')
            ->select('*')
            ->where('acm_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('acm.mom.acm_mom_listing')->with(['acm_mom_item'=>$acm_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'acm'=>$acm]);
    }

    public function acmAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        //$department_id = $request->input('department_id');
        $acm_no = $request->input('acm_no');

        $getAcmAgendaItems = DB::table('acm_agenda_item')
            ->select('acm_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'acm_agenda_item.created_by', '=', 'employees.emp_id')
            ->where('acm_agenda_item.acm_no',$acm_no)
            ->where('acm_agenda_item.final_item','Y')
            ->get();

        $getAcmAgendaItemsDocuments = DB::table('acm_agenda_documents')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $getAcmMomItemsDocuments = DB::table('acm_minute_of_meeting_document')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $response = '';

        foreach($getAcmAgendaItems as $key => $item){
            $item->documents = $getAcmAgendaItemsDocuments->get($item->acm_agenda_item_no) ?? [];
            $item->document = $getAcmMomItemsDocuments->get($item->acm_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->acm_no.'</td>
                                <td>'.$item->acm_agenda_item_no.'</td>
                                <td>'.htmlspecialchars_decode(strip_tags($item->description)).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/acm_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/acm_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-acm-mom-item').'" method="POST" target="_blank">';
            $response .= csrf_field();
            $response .= '<input type="hidden" name="acm_no" id="acm_no" value="'.$item->acm_no.'">
                                    <input type="hidden" name="acm_agenda_id" id="acm_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="acm_agenda_item_no" id="acm_agenda_item_no" value="'.$item->acm_agenda_item_no.'">
                                    <input type="hidden" name="acm_agenda_item_desc" id="acm_agenda_item_desc" value="'.htmlspecialchars_decode(strip_tags($item->description)).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }

    public function createAcmAgendaItem(){

        $query = DB::table('acm_agenda')->select('*')->where('acm_status','Active')->first();

        $agenda_item = DB::table('acm_agenda_item')->select('*')->where(['acm_no'=>$query->acm_no])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = 'ACM-'.$query->acm_no.'.'.$agenda_item;
        $acm_no = $query->acm_no;

        return view('acm.agenda.create_acm_agenda')->with(['item_no'=>$item_no, 'acm_no'=>$acm_no]);
    }

    public function createAcmAgendaItemStore(Request $request){

        $post['acm_agenda_item_no'] = $request->input('agenda_item_no');
        $post['acm_no'] = $request->input('acm_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('acm_agenda_item')->insert($post);

        if(isset($request->agenda_document)){
            $random_number = '';
            foreach ($request->agenda_document as $item){

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['acm_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/acm_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['acm_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['acm_no'] = $request->input('acm_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('acm_agenda_documents')->insert($doc);
            }
        }

        return redirect('/acm/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }


    public function createAcmMomItem(Request $request){
        $acm_no = $request->input('acm_no');
        $acm_agenda_id = $request->input('acm_agenda_id');
        $acm_agenda_item_no = $request->input('acm_agenda_item_no');
        $acm_agenda_item_desc = $request->input('acm_agenda_item_desc');

        return view('acm.mom.create_mom')->with(['acm_no'=>$acm_no, 'acm_agenda_id'=>$acm_agenda_id, 'acm_agenda_item_no'=>$acm_agenda_item_no, 'acm_agenda_item_desc'=>$acm_agenda_item_desc]);
    }


    public function createAcmMomItemStore(Request $request){

        $post['acm_agenda_item_no'] = $request->input('agenda_item_no');
        $post['acm_no'] = $request->input('acm_no');
        $post['discussion'] = $request->input('acm_mom_item_discussion');
        $post['resolution'] = $request->input('acm_mom_item_resolution');
        //$post['send_to_acm'] = $request->input('send_to_acm');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('acm_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('acm_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['acm_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/acm_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['acm_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['acm_no'] = $request->input('acm_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('acm_minute_of_meeting_document')->insert($doc);
            }

        }

        return redirect('/acm/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);

    }


    public function acmFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('acm_agenda_item')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/acm/agenda/item/listing')->with(['status'=>'Record update successfully']);

    }


    public function acmAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $acm_agenda_items = DB::table('acm_agenda_item')
            ->select('acm_agenda_item.*', 'employees.emp_name','acm_agenda.*')
            ->join('employees', 'acm_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('acm_agenda', 'acm_agenda.acm_no', '=', 'acm_agenda_item.acm_no')
            ->where('acm_agenda_item.acm_no',$input['agenda_no'])
            ->where('acm_agenda_item.final_item','Y')
            ->get();

        if(count($acm_agenda_items)==0){
            return redirect('/acm/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        //$faculty=DB::select("select * from faculties where faculty_id='".$acm_agenda_items[0]->faculty_id."'");

        $documents = DB::table('acm_agenda_documents')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOF Agenda Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        //PDF::line(85, 24, 125, 24);
        //PDF::Text(85, 18, "BOF Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(62, 26, 'faculty');
        PDF::Text(42, 26, "AGENDA FOR THE MEETING OF ".$acm_agenda_items[0]->acm_no." ACADEMIC COUNCIL");
        PDF::Text(50, 32, "SCHEDULED TO BE HELD ON ".date('d, F Y',strtotime($acm_agenda_items[0]->date_of_acm)));

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(50, 37, "AGENDA OF THE  BOARD OF STUDIES MEETING");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(60, 45, $bof_agenda_items[0]->department);



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 40, 205, 40, $style1);

//        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 44, 194, 44, $style2);
//
//        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 50, 205, 50, $style3);
//
//        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(33, 32, 33, 57, $style4);
//
//        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(125, 44, 125, 57, $style5);
//
//        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(140, 44, 140, 57, $style6);
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(175, 44, 175, 57, $style7);
//
//        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(194, 32, 194, 57, $workhr);
//
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(165, 32, 165, 57, $style7);


//        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
//
        PDF::SetFont('times', '', 10);
        $tbl = '';

        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($acm_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->acm_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.htmlspecialchars_decode(strip_tags($val->description)).'</p>';
        }
        $tbl .= ' </ol>';


//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('ACM_Agenda.pdf', 'I');

    }


    public function acmMomReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $acm_agenda_items = DB::table('acm_agenda_item')
            ->select('acm_agenda_item.*', 'employees.emp_name','acm_agenda.*')
            ->join('employees', 'acm_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('acm_agenda', 'acm_agenda.acm_no', '=', 'acm_agenda_item.acm_no')
            ->where('acm_agenda_item.acm_no',$input['agenda_no'])
            ->where('acm_agenda_item.final_item','Y')
            ->get();

        if(count($acm_agenda_items)==0){
            return redirect('/acm/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        //$faculty=DB::select("select * from faculties where faculty_id='".$acm_agenda_items[0]->faculty_id."'");

        $documents = DB::table('acm_agenda_documents')
            ->select('acm_agenda_item_no', 'document')
            ->get()
            ->groupBy('acm_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BOF Agenda Report');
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

        $userutl = public_path("/assets/images/payslip-logo.jpg");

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
        PDF::Text(76, 10, "In Pursuit of Excellence");

        PDF::SetFont('times','B', 10);
        PDF::Text(180, 20, " ". date('d M Y')  );

        PDF::SetFont('times', '', 13);
        //PDF::line(85, 24, 125, 24);
        //PDF::Text(85, 18, "BOF Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(62, 26, 'faculty');
        PDF::Text(42, 26, "AGENDA FOR THE MEETING OF ".$acm_agenda_items[0]->acm_no." ACADEMIC COUNCIL");
        PDF::Text(50, 32, "SCHEDULED TO BE HELD ON ".date('d, F Y',strtotime($acm_agenda_items[0]->date_of_acm)));

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(50, 37, "AGENDA OF THE  BOARD OF STUDIES MEETING");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(60, 45, $bof_agenda_items[0]->department);



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 40, 205, 40, $style1);

//        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 44, 194, 44, $style2);
//
//        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(5, 50, 205, 50, $style3);
//
//        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(33, 32, 33, 57, $style4);
//
//        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(125, 44, 125, 57, $style5);
//
//        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(140, 44, 140, 57, $style6);
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(175, 44, 175, 57, $style7);
//
//        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(194, 32, 194, 57, $workhr);
//
//
//        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
//        PDF::line(165, 32, 165, 57, $style7);


//        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
//
        PDF::SetFont('times', '', 10);
        $tbl = '';

        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($acm_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->acm_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.htmlspecialchars_decode(strip_tags($val->description)).'</p>';
        }
        $tbl .= ' </ol>';


//
//        $tbl .= ' <ul>';
//
//        $tbl .= ' <p>Review and confirmation of 14th BoS meeting minutes </p>';
//
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//
//        $tbl .= ' </ul>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('ACM_MOM.pdf', 'I');

    }





}
