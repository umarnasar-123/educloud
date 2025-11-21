<?php

namespace App\Http\Controllers\Basar;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BasarController extends Controller
{
    public function openBasar(){
        $basar_no = DB::table('basar')->select('*')->get();
        return view('basar.basar')->with(['basar_no'=>$basar_no]);
    }

    public function saveOpenBasar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'basar_no' => 'required|unique:basar|max:255',
            'status' => 'required',
        ]);

        $userprofile = $request->session()->get('userinfo');

        $post['basar_no'] = $request->basar_no;
        $post['status'] = $request->status;
        $post['created_by'] = $userprofile->emp_id;
        $post['created_at'] = date('Y-m-d H:i:s');

        DB::table('basar')->where('status','Open')->update(['status'=>'Close']);
        DB::table('basar')->insert($post);

        return redirect('/open/basar')->with(['status'=>'Basar Created Successfully']);
    }

    public function basarListing(){

        $basar = DB::table('basar_items')
            ->select('basar_items.id','basar_items.item_no','basar_items.basar_no','basar_items.title','basar_items.description','basar_items.discussion','basar_items.resolution','basar_items.created_by','basar_items.created_at')
            ->distinct()
            ->get();

        return view('basar.basar_listing')->with(['basar'=>$basar]);
    }

    public function createBasar(){
        $basar_no = DB::table('basar')->select('basar_no')->where('status','Open')->first();
        return view('basar.basar_form')->with(['basar_no'=>$basar_no]);
    }

    public function saveBasar(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');

        $post['item_no'] = $request->basar_no.'-'.$request->item_no;
        $post['basar_no'] = $request->basar_no;
        $post['title'] = $request->title;
        $post['description'] = $request->description;
        $post['discussion'] = $request->discussion;
        $post['resolution'] = $request->resolution;
        $post['created_by'] = $userprofile->emp_id;
        $post['created_at'] = date('Y-m-d H:i:s');
        $document = $request->document;

        $check = DB::table('basar_items')->select('item_no')->where('item_no',$post['item_no'])->first();

        if(empty($check)){
            $query = DB::table('basar_items')->insertGetId($post);

            /*if(isset($document)) {
                $files = [];
                if ($request->file('document')) {
                    foreach ($request->file('document') as $key => $file) {
                        $file_name = time() . rand(1, 99) . '.' . $file->extension();
                        $file->move(public_path('basar'), $file_name);
                        $files[]['name'] = $file_name;
                    }
                }

                foreach ($files as $key => $file) {
                    $data['basar_id'] = $query;
                    $data['files'] = $file['name'];
                    $data['created_at'] = date('Y-m-d H:i:s');
                    DB::table('basar_documents')->insert($data);
                }

            }*/

            return redirect('/basar/listing')->with(['status'=>'Basar item Created Successfully']);
        } else {
            return redirect('/basar/listing')->with(['errors'=>'Basar item already exist']);
        }

    }

    public function editBasar(Request $request){
        $recId = decrypt($request->id);

        $record = DB::table('basar_items')->select('*')->where('id',$recId)->first();

        return view('basar.edit_basar_form')->with(['record'=>$record]);
    }

    public function updateBasar(Request $request){
        $userprofile = $request->session()->get('userinfo');

        $post['item_no'] = $request->basar_no.'-'.$request->item_no;
        $post['basar_no'] = $request->basar_no;
        $post['title'] = $request->title;
        $post['description'] = $request->description;
        $post['discussion'] = $request->discussion;
        $post['resolution'] = $request->resolution;
        $post['updated_by'] = $userprofile->emp_id;
        $post['updated_at'] = date('Y-m-d H:i:s');
        $document = $request->document;

        $check = DB::table('basar_items')->select('item_no')->where('item_no',$post['item_no'])->first();

        if(empty($check)){
            $query = DB::table('basar_items')->insertGetId($post);

            if(isset($document)) {
                $files = [];
                if ($request->file('document')) {
                    foreach ($request->file('document') as $key => $file) {
                        $file_name = time() . rand(1, 99) . '.' . $file->extension();
                        $file->move(public_path('basar'), $file_name);
                        $files[]['name'] = $file_name;
                    }
                }

                foreach ($files as $key => $file) {
                    $data['basar_id'] = $query;
                    $data['files'] = $file['name'];
                    $data['created_at'] = date('Y-m-d H:i:s');
                    DB::table('basar_documents')->insert($data);
                }

            }

            return redirect('/basar/listing')->with(['status'=>'Basar item Uupdated Successfully']);
        } else {
            return redirect('/basar/listing')->with(['errors'=>'Basar item already exist']);
        }
    }


    public function basarTopics(){


        $faculties=DB::select("select * from faculties");
        return view('basar.basar_topic_form')->with(['faculties'=>$faculties]);
    }

    public function basarTopicsPost(Request $request){
        $input=$request->all();
        $title=$input['title'];
        //dd($input);
        $check=DB::table('basartopics')->where('basar_topic','like','%'.$title.'%')->get();
        //dd($check);
        if(count($check)>0){
            $message='Duplicate data found !';
        }else{
            $insert=DB::insert("INSERT INTO basartopics (basar_no,program_name,faculty_id,basar_topic)VALUES ('".$input['basrId']."', '".$input['programName']."', '".$input['faculty_id']."','".$input['title']."')");
            $message='Data Insert Successfully';
        }

return (['status'=>200,'message'=> $message]);
        //return view('basar.basar_topic_form');
    }
    public function basarTopicsList(){

        $topic_list=DB::select("select * from basartopics");
        return view('basar.basar_topics_list')->with(['topic_list'=>$topic_list]);

    }

    public function basarTopicsSearch(Request $request)
    {
        $searchText = $request->input('search_text');

        // Fetch all items from the database
        $texts = DB::table('basartopics')->get();
        $results = [];

        foreach ($texts as $text) {
            similar_text($searchText, $text->basar_topic, $percent);

            // Only add results where the match percentage is between 90 and 100
            if ($percent >= 60) {
                $results[] = [
                    'text' => $text->basar_topic,
                    'Basar_no' => $text->basar_no,
                    'program_name' => $text->program_name,
                    'percent' => $percent,
                ];
            }
        }

        return response()->json($results);
    }


    public function basarTopicsChecker(){

        return view('basar.basr_topic_checker');

    }


    //DRC
    public function drcListing(){

        $drc = DB::table('drc_agenda')
            ->select('drc_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'drc_agenda.created_by', '=', 'employees.emp_id')
            ->distinct()
            ->get();

        return view('drc.drc_listing')->with(['drc'=>$drc]);
    }


    public function createDrc(Request $request){
        $user = $request->userinfo;

        return view('drc.create_drc')->with(['userinfo'=>$user]);
    }


    public function createDrcStore(Request $request){

        $query = DB::table('drc_agenda')->get();

        if(count($query) > 0){
            DB::table('drc_agenda')->update(['drc_status'=>'']);
        }

        $post['faculty_name'] = $request->input('faculty');
        $post['faculty_id'] = $request->input('faculty_id');
        $post['department'] = $request->input('department');
        $post['depart_id'] = $request->input('department_id');
        $post['drc_no'] = $request->input('drc_no');
        $post['date_of_drc'] = $request->input('drc_date');
        $post['created_by'] = $request->userinfo->emp_id;
        $post['project_id'] = $request->userinfo->project_id;
        $post['project_name'] = $request->userinfo->project;

        DB::table('drc_agenda')->insert($post);

        return redirect('/create/drc/agenda/item');

    }



    public function createDrcAgendaItem(){

        $query = DB::table('drc_agenda')->select('*')->where('drc_status','Active')->first();

        $agenda_item = DB::table('drc_agenda_items')->select('*')->where(['drc_no'=>$query->drc_no])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = $query->faculty_name.'-DRC-'.str_replace(' ','-',$query->department).'-'.$query->drc_no.'.'.$agenda_item;
        $drc_no = $query->drc_no;

        return view('drc.agenda.create_drc_agenda')->with(['item_no'=>$item_no, 'drc_no'=>$drc_no]);
    }



    public function createDrcAgendaItemStore(Request $request){

        $post['drc_agenda_item_no'] = $request->input('agenda_item_no');
        $post['drc_no'] = $request->input('drc_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('drc_agenda_items')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['drc_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/drc_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['drc_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['drc_no'] = $request->input('drc_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('drc_agenda_documents')->insert($doc);
            }
        }

        return redirect('/drc/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }



    public function drcAgendaItemListing(){
        $drc_agenda_no=DB::select("select drc_no from drc_agenda");

        $drc_agenda_items = DB::table('drc_agenda_items')
            ->select('drc_agenda_items.*', 'employees.emp_name')
            ->join('employees', 'drc_agenda_items.created_by', '=', 'employees.emp_id')
            ->orderBy('drc_no','asc')
            ->get();

        $documents = DB::table('drc_agenda_documents')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');

        return view('drc.agenda.drc_agenda_listing')->with(['drc_agenda_item'=>$drc_agenda_items,'drc_agenda_no'=>$drc_agenda_no, 'documents'=>$documents]);
    }



    public function drcAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;
        $drc_agenda_no=DB::select("select drc_no from drc_agenda");
        $drc_mom_items = DB::table('drc_minute_of_meeting')
            ->select('drc_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'drc_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('drc_minute_of_meeting_document')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');

        $drc = DB::table('drc_agenda')
            ->select('*')
            ->where('drc_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        $departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        return view('drc.mom.drc_fetch_agenda_listing')->with(['drc_mom_item'=>$drc_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'departments'=>$departments, 'drc'=>$drc,'drc_agenda_no'=>$drc_agenda_no]);
    }



    public function drcAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        $department_id = $request->input('department_id');
        $drc_no = $request->input('drc_no');

        $getDrcAgendaItems = DB::table('drc_agenda_items')
            ->select('drc_agenda_items.*', 'employees.emp_name')
            ->join('employees', 'drc_agenda_items.created_by', '=', 'employees.emp_id')
            ->where('drc_agenda_items.drc_no',$drc_no)
            ->where('drc_agenda_items.final_item','Y')
            ->get();

        $getDrcAgendaItemsDocuments = DB::table('drc_agenda_documents')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');


        $getDrcMomItemsDocuments = DB::table('drc_minute_of_meeting_document')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');

        $response = '';

        foreach($getDrcAgendaItems as $key => $item){
            $item->documents = $getDrcAgendaItemsDocuments->get($item->drc_agenda_item_no) ?? [];
            $item->document = $getDrcMomItemsDocuments->get($item->drc_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->drc_no.'</td>
                                <td>'.$item->drc_agenda_item_no.'</td>
                                <td>'.strip_tags($item->description).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/drc_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/drc_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-drc-mom-item').'" method="POST" target="_blank">';
            $response .= csrf_field();
            $response .= '<input type="hidden" name="drc_no" id="drc_no" value="'.$item->drc_no.'">
                                    <input type="hidden" name="drc_agenda_id" id="drc_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="drc_agenda_item_no" id="drc_agenda_item_no" value="'.$item->drc_agenda_item_no.'">
                                    <input type="hidden" name="drc_agenda_item_desc" id="drc_agenda_item_desc" value="'.strip_tags($item->description).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }



    public function drcMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $drc_mom_items = DB::table('drc_minute_of_meeting')
            ->select('drc_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'drc_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('drc_minute_of_meeting_document')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');

        $drc = DB::table('drc_agenda')
            ->select('*')
            ->where('drc_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        $departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        return view('drc.mom.drc_mom_listing')->with(['drc_mom_item'=>$drc_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'departments'=>$departments, 'drc'=>$drc]);
    }



    public function createDrcMomItem(Request $request){
        $drc_no = $request->input('drc_no');
        $drc_agenda_id = $request->input('drc_agenda_id');
        $drc_agenda_item_no = $request->input('drc_agenda_item_no');
        $drc_agenda_item_desc = $request->input('drc_agenda_item_desc');

        return view('drc.mom.create_mom')->with(['drc_no'=>$drc_no, 'drc_agenda_id'=>$drc_agenda_id, 'drc_agenda_item_no'=>$drc_agenda_item_no, 'drc_agenda_item_desc'=>$drc_agenda_item_desc]);
    }




    public function createDrcMomItemStore(Request $request){

        $post['drc_agenda_item_no'] = $request->input('agenda_item_no');
        $post['drc_no'] = $request->input('drc_no');
        $post['discussion'] = $request->input('drc_mom_item_discussion');
        $post['resolution'] = $request->input('drc_mom_item_resolution');
        $post['send_to_frc'] = $request->input('send_to_frc');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('drc_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('drc_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['drc_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/drc_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['drc_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['drc_no'] = $request->input('drc_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('drc_minute_of_meeting_document')->insert($doc);
            }

        }

        return redirect('/drc/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);
    }




    public function drcFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('drc_agenda_items')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/drc/agenda/item/listing')->with(['status'=>'Record update successfully']);
    }



    public function DRCAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $drc_agenda_items = DB::table('drc_agenda_items')
            ->select('drc_agenda_items.*', 'employees.emp_name','drc_agenda.*')
            ->join('employees', 'drc_agenda_items.created_by', '=', 'employees.emp_id')
            ->join('drc_agenda', 'drc_agenda.drc_no', '=', 'drc_agenda_items.drc_no')
            ->where('drc_agenda_items.drc_no',$input['agenda_no'])
            ->where('drc_agenda_items.final_item','Y')
            ->get();

        if(count($drc_agenda_items)==0){
            return redirect('/drc/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$drc_agenda_items[0]->faculty_id."'");

        $documents = DB::table('drc_agenda_documents')
            ->select('drc_agenda_item_no', 'document')
            ->get()
            ->groupBy('drc_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('DRC Agenda Report');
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
        PDF::Text(85, 18, "DRC Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, "".$faculty[0]->faculty."");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "AGENDA OF THE ".$drc_agenda_items[0]->bos_no."TH BOARD OF STUDIES MEETING");
        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(75, 45, "".$drc_agenda_items[0]->department." ");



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
        $tbl .= ' <p>The Board of Studies (BoS) meeting will be held on '.date('d, F Y',strtotime($drc_agenda_items[0]->date_of_drc)).' at the Chair
BME Office, FEST, Hamdard University Main Campus, Karachi. The following agenda
points will be discussed in the meeting. </p>';

        $tbl .= ' <ol>';
        foreach ($drc_agenda_items as $key => $val){
            //dd($val);

            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->drc_agenda_item_no.'</u></h3></li>';
            $tbl .= ' <p>'.strip_tags($val->description).' </p>';
//        $tbl .= ' <ul style="margin: 0px;height: 0px;">';
//        $tbl .= ' <li>Annex BME-15.1 The 14th BoS Meeting minutes</li>';
//        $tbl .= ' </ul>';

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


        PDF::Output('DRC_Agenda.pdf', 'I');

    }




    public function DRCMOMReport(Request $request){

        $userprofile = $request->session()->get('userinfo');

        $input=$request->all();

        $drc_agenda_items = DB::table('drc_agenda_items')
            ->select('drc_agenda_items.*', 'employees.emp_name','drc_agenda.*')
            ->join('employees', 'drc_agenda_items.created_by', '=', 'employees.emp_id')
            ->join('drc_agenda', 'drc_agenda.drc_no', '=', 'drc_agenda_items.drc_no')
            ->where('drc_agenda_items.drc_no',$input['agenda_no'])
            ->where('drc_agenda_items.final_item','Y')
            ->get();

        if(count($drc_agenda_items)==0){
            return redirect('/drc/agenda/item/listing/fetch')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$drc_agenda_items[0]->faculty_id."'");

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('DRC MOM Report');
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
        PDF::Text(90, 18, "DRC MOM Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, "".$faculty[0]->faculty."");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "MINUTES OF THE ".$drc_agenda_items[0]->bos_no."TH BOARD OF STUDIES MEETING");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(75, 45, "".$drc_agenda_items[0]->department." ");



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
        $tbl .= ' <p>The Board of Studies (BoS) meeting was held on '.date('d, F Y',strtotime($drc_agenda_items[0]->date_of_drc)).' at the Chair BME
Office, FEST, Hamdard University Main Campus, Karachi. The meeting was started with the
recitation of verses from the Holy Quran by Engr. Dr. Muhammad Faris, Assistant Professor and
Program In-Charge BME. Engr. Prof. Dr. Tariq Javid, Chairman BME and Convener of the
meeting welcomed the members and thanked them for attending the meeting in hybrid mode. Then
the agenda items were presented by Dr. Faris, Secretary BoS and discussed as follows. </p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';

        foreach ($drc_agenda_items as $key => $val) {
            $tbl .= '<li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->drc_agenda_item_no.': </u></h3></li>';
            $tbl .= '<p>'.strip_tags($val->description).'</p>';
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


        PDF::Output('DRC_MOM.pdf', 'I');
    }



    //FRC FUNCTIONS
    public function frcListing(){

        $frc = DB::table('frc_agenda')
            ->select('frc_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'frc_agenda.created_by', '=', 'employees.emp_id')
            ->distinct()
            ->get();

        return view('frc.frc_listing')->with(['frc'=>$frc]);
    }


    public function createFrc(Request $request){
        $user = $request->userinfo;

        return view('frc.create_frc')->with(['userinfo'=>$user]);
    }

    public function createFrcStore(Request $request){

        $query = DB::table('frc_agenda')->get();

        if(count($query) > 0){
            DB::table('frc_agenda')->update(['frc_status'=>'']);
        }

        $post['faculty_name'] = $request->input('faculty');
        $post['faculty_id'] = $request->input('faculty_id');
        //$post['department'] = $request->input('department');
        //$post['depart_id'] = $request->input('department_id');
        $post['frc_no'] = $request->input('frc_no');
        $post['date_of_frc'] = $request->input('frc_date');
        $post['created_by'] = $request->userinfo->emp_id;
        $post['project_id'] = $request->userinfo->project_id;
        $post['project_name'] = $request->userinfo->project;

        DB::table('frc_agenda')->insert($post);

        $getItemFromDRC = DB::table('drc_agenda_items')
            ->select('drc_agenda_items.*', 'drc_agenda.drc_status as drc_status', 'drc_minute_of_meeting.discussion', 'drc_minute_of_meeting.resolution')
            ->join('drc_agenda', 'drc_agenda_items.drc_no', '=', 'drc_agenda.drc_no')
            ->join('drc_minute_of_meeting', 'drc_agenda_items.drc_agenda_item_no', '=', 'drc_minute_of_meeting.drc_agenda_item_no')
            ->where('drc_agenda_items.final_item','Y')
            ->where('drc_agenda.drc_status','Active')
            ->where('drc_minute_of_meeting.send_to_frc','Yes')
            ->get();


        foreach ($getItemFromDRC as $item){

            $agenda_item = DB::table('frc_agenda_item')->select('*')->where(['frc_no'=>$post['frc_no']])->get();

            if(count($agenda_item) == 0){
                $agenda_item = 1;
            } else {
                $agenda_item = count($agenda_item)+1;
            }

            $item_no = $post['faculty_name'].'-FRC-'.$post['frc_no'].'.'.$agenda_item;

            $p['frc_agenda_item_no'] = $item_no;
            $p['frc_no'] = $request->input('frc_no');
            $p['description'] = $item->description;
            $p['created_by'] = $item->created_by;
            $p['drc_agenda_item_no'] = $item->drc_agenda_item_no;

            DB::table('frc_agenda_item')->insert($p);
        }

        return redirect('/create/frc/agenda/item');

    }

    public function frcAgendaItemListing(){
        $frc_agenda_item = DB::table('frc_agenda_item')
            ->select('frc_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'frc_agenda_item.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('frc_agenda_documents')
            ->select('frc_agenda_item_no', 'document')
            ->get()
            ->groupBy('frc_agenda_item_no');

        $frc_agenda_no=DB::select("select frc_no from frc_agenda");

        return view('frc.agenda.frc_agenda_listing')->with(['frc_agenda_item'=>$frc_agenda_item, 'documents'=>$documents, 'frc_agenda_no'=>$frc_agenda_no]);
    }


    public function frcAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;

        $frc_agenda_no=DB::select("select frc_no from frc_agenda");

        $frc_mom_items = DB::table('frc_minute_of_meeting')
            ->select('frc_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'frc_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('frc_minute_of_meeting_document')
            ->select('frc_agenda_item_no', 'document')
            ->get()
            ->groupBy('frc_agenda_item_no');

        $frc = DB::table('frc_agenda')
            ->select('*')
            ->where('frc_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('frc.mom.frc_fetch_agenda_listing')->with(['frc_mom_item'=>$frc_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'frc'=>$frc, 'frc_agenda_no'=>$frc_agenda_no]);
    }


    public function frcMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $frc_mom_items = DB::table('frc_minute_of_meeting')
            ->select('frc_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'frc_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('frc_minute_of_meeting_document')
            ->select('frc_mom_item_no', 'document')
            ->get()
            ->groupBy('frc_mom_item_no');

        $frc = DB::table('frc_agenda')
            ->select('*')
            ->where('frc_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('frc.mom.frc_mom_listing')->with(['frc_mom_item'=>$frc_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'frc'=>$frc]);
    }

    public function frcAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        //$department_id = $request->input('department_id');
        $frc_no = $request->input('frc_no');

        $getFrcAgendaItems = DB::table('frc_agenda_item')
            ->select('frc_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'frc_agenda_item.created_by', '=', 'employees.emp_id')
            ->where('frc_agenda_item.frc_no',$frc_no)
            ->where('frc_agenda_item.final_item','Y')
            ->get();

        $getFrcAgendaItemsDocuments = DB::table('frc_agenda_documents')
            ->select('frc_agenda_item_no', 'document')
            ->get()
            ->groupBy('frc_agenda_item_no');

        $getFrcMomItemsDocuments = DB::table('frc_minute_of_meeting_document')
            ->select('frc_agenda_item_no', 'document')
            ->get()
            ->groupBy('frc_agenda_item_no');

        $response = '';

        foreach($getFrcAgendaItems as $key => $item){
            $item->documents = $getFrcAgendaItemsDocuments->get($item->frc_agenda_item_no) ?? [];
            $item->document = $getFrcMomItemsDocuments->get($item->frc_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->frc_no.'</td>
                                <td>'.$item->frc_agenda_item_no.'</td>
                                <td>'.strip_tags($item->description).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/frc_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/frc_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-frc-mom-item').'" method="POST" target="_blank">';
            $response .= csrf_field();
            $response .= '<input type="hidden" name="frc_no" id="frc_no" value="'.$item->frc_no.'">
                                    <input type="hidden" name="frc_agenda_id" id="frc_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="frc_agenda_item_no" id="frc_agenda_item_no" value="'.$item->frc_agenda_item_no.'">
                                    <input type="hidden" name="frc_agenda_item_desc" id="frc_agenda_item_desc" value="'.strip_tags($item->description).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }

    public function createFrcAgendaItem(){

        $query = DB::table('frc_agenda')->select('*')->where('frc_status','Active')->first();

        $agenda_item = DB::table('frc_agenda_item')->select('*')->where(['frc_no'=>$query->frc_no])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = $query->faculty_name.'-FRC-'.$query->frc_no.'.'.$agenda_item;
        $frc_no = $query->frc_no;

        return view('frc.agenda.create_frc_agenda')->with(['item_no'=>$item_no, 'frc_no'=>$frc_no]);
    }

    public function createFrcAgendaItemStore(Request $request){

        $post['frc_agenda_item_no'] = $request->input('agenda_item_no');
        $post['frc_no'] = $request->input('frc_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('frc_agenda_item')->insert($post);

        if(isset($request->agenda_document)){
            $random_number = '';
            foreach ($request->agenda_document as $item){

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['frc_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/frc_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['frc_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['frc_no'] = $request->input('frc_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('frc_agenda_documents')->insert($doc);
            }
        }

        return redirect('/frc/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }


    public function createFrcMomItem(Request $request){
        $frc_no = $request->input('frc_no');
        $frc_agenda_id = $request->input('frc_agenda_id');
        $frc_agenda_item_no = $request->input('frc_agenda_item_no');
        $frc_agenda_item_desc = $request->input('frc_agenda_item_desc');

        return view('frc.mom.create_mom')->with(['frc_no'=>$frc_no, 'frc_agenda_id'=>$frc_agenda_id, 'frc_agenda_item_no'=>$frc_agenda_item_no, 'frc_agenda_item_desc'=>$frc_agenda_item_desc]);
    }


    public function createFrcMomItemStore(Request $request){

        $post['frc_agenda_item_no'] = $request->input('agenda_item_no');
        $post['frc_no'] = $request->input('frc_no');
        $post['discussion'] = $request->input('frc_mom_item_discussion');
        $post['resolution'] = $request->input('frc_mom_item_resolution');
        $post['send_to_basr'] = $request->input('send_to_basr');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('frc_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('frc_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['frc_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/frc_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['frc_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['frc_no'] = $request->input('frc_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('frc_minute_of_meeting_document')->insert($doc);
            }

        }

        return redirect('/frc/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);

    }


    public function frcFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('frc_agenda_item')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/frc/agenda/item/listing')->with(['status'=>'Record update successfully']);

    }



    public function FRCAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $frc_agenda_items = DB::table('frc_agenda_item')
            ->select('frc_agenda_item.*', 'employees.emp_name','frc_agenda.*')
            ->join('employees', 'frc_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('frc_agenda', 'frc_agenda.frc_no', '=', 'frc_agenda_item.frc_no')
            ->where('frc_agenda_item.frc_no',$input['agenda_no'])
            ->where('frc_agenda_item.final_item','Y')
            ->get();

        if(count($frc_agenda_items)==0){
            return redirect('/frc/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$frc_agenda_items[0]->faculty_id."'");

        $documents = DB::table('frc_agenda_documents')
            ->select('frc_agenda_item_no', 'document')
            ->get()
            ->groupBy('frc_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('FRC Agenda Report');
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
        PDF::Text(85, 18, "FRC Agenda Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, $faculty[0]->faculty);

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "AGENDA OF THE ".$frc_agenda_items[0]->frc_no."TH BOARD OF STUDIES MEETING");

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
        $tbl .= ' <p>The Board of Studies (BoS) meeting will be held on '.date('d, F Y',strtotime($frc_agenda_items[0]->date_of_frc)).' at the Chair
BME Office, FEST, Hamdard University Main Campus, Karachi. The following agenda
points will be discussed in the meeting. </p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($frc_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->frc_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.strip_tags($val->description).'</p>';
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


        PDF::Output('FRC_Agenda.pdf', 'I');

    }


    public function FRCMOMReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $frc_agenda_items = DB::table('frc_agenda_item')
            ->select('frc_agenda_item.*', 'employees.emp_name','frc_agenda.*')
            ->join('employees', 'frc_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('frc_agenda', 'frc_agenda.frc_no', '=', 'frc_agenda_item.frc_no')
            ->where('frc_agenda_item.frc_no',$input['agenda_no'])
            ->where('frc_agenda_item.final_item','Y')
            ->get();

        if(count($frc_agenda_items)==0){
            return redirect('/frc/agenda/item/listing/fetch')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        $faculty=DB::select("select * from faculties where faculty_id='".$frc_agenda_items[0]->faculty_id."'");


        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('FRC MOM Report');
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
        PDF::Text(90, 18, "FRC MOM Report");

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, $faculty[0]->faculty);

        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        PDF::Text(50, 37, "MINUTES OF THE ".$frc_agenda_items[0]->frc_no."TH BOARD OF FACULTY MEETING");
        PDF::SetFont('times', '', 13);
//        PDF::line(62, 30, 138, 30);
        //PDF::Text(60, 45, "Department of Biomedical Engineering ");



        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 35, 205, 35, $style1);



        PDF::SetFont('times', '', 10);
        $tbl = '';
        $tbl .= ' <p>'.$frc_agenda_items[0]->frc_no.' meeting of FRC was held on '.date('d, F Y',strtotime($frc_agenda_items[0]->date_of_frc)).', at FEST Conference Room,
Hamdard University Karachi. After the recitation of Holy Quran, the Chair welcomed all the members.</p>';


        $tbl .= ' <ol style="margin: 0px;height: 0px;">';
        foreach ($frc_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->frc_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.strip_tags($val->description).'</p>';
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


        PDF::Output('FRC_MOM.pdf', 'I');
    }



    //BASR FUNCTIONS
    public function basrListing(){

        $basr = DB::table('basr_agenda')
            ->select('basr_agenda.*', 'employees.emp_name as emp_name')
            ->join('employees', 'basr_agenda.created_by', '=', 'employees.emp_id')
            ->distinct()
            ->get();

        return view('basr.basr_listing')->with(['basr'=>$basr]);
    }


    public function createBasr(Request $request){
        $user = $request->userinfo;

        return view('basr.create_basr')->with(['userinfo'=>$user]);
    }

    public function createBasrStore(Request $request){

        $query = DB::table('basr_agenda')->get();

        if(count($query) > 0){
            DB::table('basr_agenda')->update(['basr_status'=>'']);
        }

        //$post['faculty_name'] = $request->input('faculty');
        //$post['faculty_id'] = $request->input('faculty_id');
        //$post['department'] = $request->input('department');
        //$post['depart_id'] = $request->input('department_id');
        $post['basr_no'] = $request->input('basr_no');
        $post['date_of_basr'] = $request->input('acm_date');
        $post['created_by'] = $request->userinfo->emp_id;
        //$post['project_id'] = $request->userinfo->project_id;
        //$post['project_name'] = $request->userinfo->project;

        DB::table('basr_agenda')->insert($post);


        $getItemFromBasr = DB::table('basr_agenda_item')
            ->select('basr_agenda_item.*', 'basr_agenda.basr_status as basr_status', 'basr_minute_of_meeting.discussion', 'basr_minute_of_meeting.resolution')
            ->join('basr_agenda', 'basr_agenda_item.basr_no', '=', 'basr_agenda.basr_no')
            ->join('basr_minute_of_meeting', 'basr_agenda_item.basr_agenda_item_no', '=', 'basr_minute_of_meeting.basr_agenda_item_no')
            ->where('basr_agenda_item.final_item','Y')
            ->where('basr_agenda.basr_status','Active')
            ->where('basr_minute_of_meeting.send_to_basr','Yes')
            ->get();


        foreach ($getItemFromBasr as $item){

            $agenda_item = DB::table('basr_agenda_item')->select('*')->where(['basr_no'=>$post['basr_no']])->get();

            if(count($agenda_item) == 0){
                $agenda_item = 1;
            } else {
                $agenda_item = count($agenda_item)+1;
            }

            $item_no = 'BASR-'.$post['basr_no'].'.'.$agenda_item;

            $p['basr_agenda_item_no'] = $item_no;
            $p['basr_no'] = $request->input('basr_no');
            $p['description'] = $item->description;
            $p['created_by'] = $item->created_by;
            $p['frc_agenda_item_no'] = $item->frc_agenda_item_no;

            DB::table('basr_agenda_item')->insert($p);
        }

        return redirect('/create/basr/agenda/item');

    }

    public function basrAgendaItemListing(){
        $basr_agenda_item = DB::table('basr_agenda_item')
            ->select('basr_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'basr_agenda_item.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('basr_agenda_documents')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $acm_agenda_no=DB::select("select basr_no from basr_agenda");


        return view('basr.agenda.basr_agenda_listing')->with(['basr_agenda_item'=>$basr_agenda_item, 'documents'=>$documents, 'basr_agenda_no'=>$basr_agenda_no]);
    }


    public function basrAgendaItemListingFetch(Request $request){
        $emp_id = $request->userinfo->emp_id;

        $basr_agenda_no=DB::select("select basr_no from basr_agenda");

        $basr_mom_items = DB::table('basr_minute_of_meeting')
            ->select('basr_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'basr_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('basr_minute_of_meeting_document')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $basr = DB::table('basr_agenda')
            ->select('*')
            ->where('basr_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('basr.mom.basr_fetch_agenda_listing')->with(['basr_mom_item'=>$basr_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'basr'=>$basr, 'basr_agenda_no'=>$basr_agenda_no]);
    }


    public function basrMomListing(Request $request){

        $emp_id = $request->userinfo->emp_id;

        $basr_mom_items = DB::table('basr_minute_of_meeting')
            ->select('basr_minute_of_meeting.*', 'employees.emp_name')
            ->join('employees', 'basr_minute_of_meeting.created_by', '=', 'employees.emp_id')
            ->get();

        $documents = DB::table('basr_minute_of_meeting_document')
            ->select('basr_mom_item_no', 'document')
            ->get()
            ->groupBy('basr_mom_item_no');

        $basr = DB::table('basr_agenda')
            ->select('*')
            ->where('basr_status', 'Active')
            ->get();

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        /*$departments = DB::select("select department_id, department_name, department_short_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");*/

        return view('basr.mom.basr_mom_listing')->with(['basr_mom_item'=>$basr_mom_items, 'documents'=>$documents,
            'faculty'=>$faculty, 'basr'=>$basr]);
    }

    public function basrAgendaItemSearch(Request $request){

        $faculty_id = $request->input('faculty_id');
        //$department_id = $request->input('department_id');
        $basr_no = $request->input('basr_no');

        $getBasrAgendaItems = DB::table('basr_agenda_item')
            ->select('basr_agenda_item.*', 'employees.emp_name')
            ->join('employees', 'basr_agenda_item.created_by', '=', 'employees.emp_id')
            ->where('basr_agenda_item.basr_no',$basr_no)
            ->where('basr_agenda_item.final_item','Y')
            ->get();

        $getBasrAgendaItemsDocuments = DB::table('basr_agenda_documents')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $getBasrMomItemsDocuments = DB::table('basr_minute_of_meeting_document')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $response = '';

        foreach($getBasrAgendaItems as $key => $item){
            $item->documents = $getBasrAgendaItemsDocuments->get($item->basr_agenda_item_no) ?? [];
            $item->document = $getBasrMomItemsDocuments->get($item->basr_agenda_item_no) ?? [];

            $response .= '<tr>
                                <td>'.++$key.'</td>
                                <td>'.$item->basr_no.'</td>
                                <td>'.$item->basr_agenda_item_no.'</td>
                                <td>'.strip_tags($item->description).'</td>
                                <td>'.$item->emp_name.' - ('.$item->created_by.')</td>
                                <td>'.date('d M, Y',strtotime($item->created_at)).'</td>
                                <td>';

            foreach( $item->documents as $doc){
                $response .= '<a href="'.url('/public/basr_agenda_item_document').'/'.$doc->document.'" target="_blank">'. $doc->document .'</a><br>';
            }

            foreach( $item->document as $docs){
                $response .= '<a href="'.url('/public/basr_mom_item_document').'/'.$docs->document.'" target="_blank">'. $docs->document .'</a><br>';
            }

            $response .= '</td>
                               <td>
                               <form action="'.route('create-basr-mom-item').'" method="POST" target="_blank">';
            $response .= csrf_field();
            $response .= '<input type="hidden" name="basr_no" id="basr_no" value="'.$item->basr_no.'">
                                    <input type="hidden" name="basr_agenda_id" id="basr_agenda_id" value="'.$item->id.'">
                                    <input type="hidden" name="basr_agenda_item_no" id="basr_agenda_item_no" value="'.$item->basr_agenda_item_no.'">
                                    <input type="hidden" name="basr_agenda_item_desc" id="basr_agenda_item_desc" value="'.strip_tags($item->description).'">
                                    <button class="btn btn-primary mr-2">Open</button>
                               </form>
                               </td>
                            </tr>';

        }

        return $response;

    }

    public function createBasrAgendaItem(){

        $query = DB::table('basr_agenda')->select('*')->where('basr_status','Active')->first();

        $agenda_item = DB::table('basr_agenda_item')->select('*')->where(['basr_no'=>$query->basr_no])->get();

        if(count($agenda_item) == 0){
            $agenda_item = 1;
        } else {
            $agenda_item = count($agenda_item)+1;
        }

        $item_no = 'BASR-'.$query->basr_no.'.'.$agenda_item;
        $basr_no = $query->basr_no;

        return view('basr.agenda.create_basr_agenda')->with(['item_no'=>$item_no, 'basr_no'=>$basr_no]);
    }

    public function createBasrAgendaItemStore(Request $request){

        $post['basr_agenda_item_no'] = $request->input('agenda_item_no');
        $post['basr_no'] = $request->input('basr_no');
        $post['description'] = $request->input('agenda_item_description');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('basr_agenda_item')->insert($post);

        if(isset($request->agenda_document)){
            $random_number = '';
            foreach ($request->agenda_document as $item){

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['basr_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/basr_agenda_item_document');

                $item->move($destinationPath, $filename);

                $doc['basr_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['basr_no'] = $request->input('basr_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;

                DB::table('basr_agenda_documents')->insert($doc);
            }
        }

        return redirect('/basr/agenda/item/listing')->with(['status'=>'Item added successfully.']);

    }


    public function createBasrMomItem(Request $request){
        $basr_no = $request->input('basr_no');
        $basr_agenda_id = $request->input('basr_agenda_id');
        $basr_agenda_item_no = $request->input('basr_agenda_item_no');
        $basr_agenda_item_desc = $request->input('basr_agenda_item_desc');

        return view('basr.mom.create_mom')->with(['basr_no'=>$basr_no, 'basr_agenda_id'=>$basr_agenda_id, 'basr_agenda_item_no'=>$basr_agenda_item_no, 'basr_agenda_item_desc'=>$basr_agenda_item_desc]);
    }


    public function createBasrMomItemStore(Request $request){

        $post['basr_agenda_item_no'] = $request->input('agenda_item_no');
        $post['basr_no'] = $request->input('basr_no');
        $post['discussion'] = $request->input('basr_mom_item_discussion');
        $post['resolution'] = $request->input('basr_mom_item_resolution');
        //$post['send_to_acm'] = $request->input('send_to_acm');
        $post['created_by'] = $request->userinfo->emp_id;

        DB::table('basr_minute_of_meeting')->insert($post);

        if(isset($request->agenda_document)) {
            $random_number = '';
            foreach ($request->agenda_document as $item) {

                $count = DB::table('basr_minute_of_meeting_document')->count();

                if ($count == 0) {
                    $rowNumber = 1;
                } else {
                    $rowNumber = ++$count;
                }

                $file = $item->getClientOriginalName();
                $file_extension = $item->getClientOriginalExtension();
                $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['basr_agenda_item_no'] . '.' . $file_extension);
                $destinationPath = public_path('/basr_mom_item_document');

                $item->move($destinationPath, $filename);

                $doc['basr_agenda_item_no'] = $request->input('agenda_item_no');
                $doc['basr_no'] = $request->input('basr_no');
                $doc['document'] = $filename;
                $doc['created_by'] = $request->userinfo->emp_id;
                $doc['id'] = $rowNumber;

                DB::table('basr_minute_of_meeting_document')->insert($doc);
            }

        }

        return redirect('/basr/agenda/item/listing/fetch')->with(['status'=>'Item added successfully.']);

    }


    public function basrFinalItem(Request $request){
        $input = $request->input('input');

        foreach ($input as $item) {
            DB::table('basr_agenda_item')->where('id', $item['agenda_id'])->update(['final_item' => 'Y']);
        }

        return redirect('/basr/agenda/item/listing')->with(['status'=>'Record update successfully']);

    }


    public function basrAgendaReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $basr_agenda_items = DB::table('basr_agenda_item')
            ->select('basr_agenda_item.*', 'employees.emp_name','basr_agenda.*')
            ->join('employees', 'basr_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('basr_agenda', 'basr_agenda.basr_no', '=', 'basr_agenda_item.basr_no')
            ->where('basr_agenda_item.basr_no',$input['agenda_no'])
            ->where('basr_agenda_item.final_item','Y')
            ->get();

        if(count($basr_agenda_items)==0){
            return redirect('/basr/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        //$faculty=DB::select("select * from faculties where faculty_id='".$acm_agenda_items[0]->faculty_id."'");

        $documents = DB::table('basr_agenda_documents')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BASR Agenda Report');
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
        PDF::Text(42, 26, "AGENDA FOR THE MEETING OF ".$basr_agenda_items[0]->basr_no." ACADEMIC COUNCIL");
        PDF::Text(50, 32, "SCHEDULED TO BE HELD ON ".date('d, F Y',strtotime($basr_agenda_items[0]->date_of_basr)));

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
        foreach ($basr_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->basr_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.strip_tags($val->description).'</p>';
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


        PDF::Output('BASR_Agenda.pdf', 'I');

    }


    public function basrMomReport(Request $request){
        $userprofile = $request->session()->get('userinfo');
        $input=$request->all();

        $basr_agenda_items = DB::table('basr_agenda_item')
            ->select('basr_agenda_item.*', 'employees.emp_name','basr_agenda.*')
            ->join('employees', 'basr_agenda_item.created_by', '=', 'employees.emp_id')
            ->join('basr_agenda', 'basr_agenda.basr_no', '=', 'basr_agenda_item.basr_no')
            ->where('basr_agenda_item.basr_no',$input['agenda_no'])
            ->where('basr_agenda_item.final_item','Y')
            ->get();

        if(count($basr_agenda_items)==0){
            return redirect('/basr/agenda/item/listing')->with(['errors'=>'There are all draft item in this report please make some item final']);
        }

        //$faculty=DB::select("select * from faculties where faculty_id='".$acm_agenda_items[0]->faculty_id."'");

        $documents = DB::table('basr_agenda_documents')
            ->select('basr_agenda_item_no', 'document')
            ->get()
            ->groupBy('basr_agenda_item_no');

        $current = date('d-m-Y');
//        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BASR Agenda Report');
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
        PDF::Text(42, 26, "AGENDA FOR THE MEETING OF ".$basr_agenda_items[0]->basr_no." ACADEMIC COUNCIL");
        PDF::Text(50, 32, "SCHEDULED TO BE HELD ON ".date('d, F Y',strtotime($basr_agenda_items[0]->date_of_basr)));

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
        foreach ($basr_agenda_items as $key => $val) {
            $tbl .= ' <li style="font-size: 13px;font-weight: 700;margin: 0px;height: 0px;"><h3 style="margin: 0px;height: 0px;"><u style="height: 0px;">Agenda Item No. '.$val->basr_agenda_item_no.': </u></h3></li>';
            $tbl .= ' <p>'.strip_tags($val->description).'</p>';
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


        PDF::Output('BASR_MOM.pdf', 'I');

    }







}
