<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Session;

class ManagingCourseController extends Controller
{
    public function index(Request $request)
    {
        $user   = Session::get('userinfo');
        //dd($user);
        $emp_code = $user->emp_id;


        $course_content = DB::select("
select
a.course_id,
a.course_title,
a.emp_id,
(select emp_name from employees where emp_id=a.emp_id) as lecturer,
 a.offer_id,
 a.offer_type,
 a.offer_no,
'Add/Edit' as  Edit_Contents,
'Download' as   Download_Profile,
(select count(*) from course_outline where course_id=a.course_id) as Weekly_Contents,
(select nvl(count(*),0) from  course_outcomes where course_id=a.course_id) as CLOs,
(select nvl(sum(nvl2(PO1DOMAINID,1,0)+nvl2(PO2DOMAINID,1,0)+nvl2(PO3DOMAINID,1,0)+nvl2(PO4DOMAINID,1,0)+nvl2(PO5DOMAINID,1,0)+nvl2(PO6DOMAINID,1,0)+
            nvl2(PO7DOMAINID,1,0)+nvl2(PO8DOMAINID,1,0)+nvl2(PO9DOMAINID,1,0)+nvl2(PO10DOMAINID,1,0)+nvl2(PO11DOMAINID,1,0)+nvl2(PO12DOMAINID,1,0)),0)
 from course_outcomes where course_id=a.course_id
) as PLOs
from active_offerings a
where (
       emp_id='" . $emp_code . "'
   )
order by a.course_title,a.offer_id desc
");

        return view('examination.online_paper.managing_course_content', ['course_content' => $course_content]);
    }

    public function courseIdPost(Request $request)
    {
        $input = $request->all();
        $course_id = $input['course_id'];

$dept=DB::select("select offer.department_id,dept.obe_type from all_offerings offer,departments dept where offer.course_id='" . $course_id . "' and dept.department_id=offer.department_id ");

        //$PLO=DB::select("select count(*) as po from po_description where po_type='".$dept[0]->obe_type."'");
        $PLO=DB::select("select * from po_description where po_type='".$dept[0]->obe_type."' order by po_id ASC ");
        $ploCount = count($PLO);

        usort($PLO, function($a, $b) {
            return intval(substr($a->po_id, 4)) - intval(substr($b->po_id, 4));
        });

        $course_outline_data = DB::select("select COURSE_ID,
            WEEK_NO,
            TOPIC,
            COS,
            DELIVERY_METHOD,
            ASSESSMENT_METHOD
            from course_outline a
            where  course_id='" . $course_id . "'
            order by week_no");



        /*$cloTab = DB::select("select
a.course_id,
(select nvl(count(*),0) from  course_outcomes where course_id=a.course_id) as CLOs
from active_offerings a
where (
       emp_id='".$input['userinfo']->emp_id."'
       and course_id = '$course_id'
   )
order by a.course_title,a.offer_id desc");*/

        $cloTab = DB::select(" select
 p.obe_implementation
 from
 active_offerings ao,  programs p
 where
 course_id = '$course_id'
 and ao.program_id = p.program_id");

        $courseObj = DB::select("select course_objectives,course_topics,recomended_books,delivery_methods,assessment_methods from courses where course_id = '$course_id' ");

        if ($ploCount) {
            for ($i = 1; $i <= $ploCount; $i++) {
               // echo '<pre>';
                //$PODomainID='PO'.$i.'DomainID';
                // Append comma if it's not the last element
                if ($i != $ploCount) {
                    $PODomainID = 'PO' . $i . 'DomainID,';
                } else {
                    // For the last element, don't append comma
                    $PODomainID = 'PO' . $i . 'DomainID';
                }
               // print_r($PODomainID);
            }
        }
//exit();

//        $clo = DB::select("select course_id,co_id,co_Description,
//                PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
//                PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
//                from course_outcomes
//                where  course_id='$course_id'
//                order by to_number(substr(co_id,instr(co_id,'-')+1))
//                ");
        $clo = DB::select("select course_id,co_id,co_description,
                 PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
                PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
                from course_outcomes
                where  course_id='$course_id'
                order by to_number(substr(co_id,instr(co_id,'-')+1))
                ");
//        dd($clo);

        $clo_data_head = '';

        $clo_data_head.='<tr style="background: black;color: white;"><td>CLO ID</td>
                                <td>CLO Description</td>';

        /*for ($i = 1; $i <= $ploCount; $i++) {
            $clo_data_head .= '      <td >PLO'.$i.'</td>';
        }*/
        foreach ( $PLO as $prow ){
            $clo_data_head .= '<td title="'.$prow->po_domain.'">'.$prow->po_id.'</td>';
        }

        $clo_data_head .= '</tr>';






        $clo_data = '';
        foreach ($clo as $row){
            $clo_data .= '<tr>
                                <td>'.$row->co_id.'</td>
                                <td style="text-align: left">'.$row->co_description.'</td>';


            if($ploCount != 10){
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>
                                <td>'.$row->po11domainid.'</td>
                                <td>'.$row->po12domainid.'</td>';
            } else {
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>';
            }


            $clo_data .= '</tr>';
        }


        $clo_data .= '<tr>
                            <td colspan="2" style="text-align: left"><a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bloomModal" class="model_img img-responsive">View Bloom Taxonomy</a></td>
                            <td></td>
                            <td></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="lo" data-toggle="modal" data-target=".learning_outcome" class="model_img img-responsive" data-course-id="'.$course_id.'" onclick="courseOutcomesData(\''.$course_id.'\')">Add / Edit Learning Outcomes</a></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="cloplo" data-toggle="modal" data-target=".cloplomapping" class="model_img img-responsive" data-course-id="'.$course_id.'" onclick="courseCoPoMappingData(\''.$course_id.'\')">Add / Edit CLO To PLO Mapping</a></td>
                        </tr>';


        $html = '';
        $num = 1;
        if (count($course_outline_data) > 0) {
            foreach ($course_outline_data as  $val) :
                $html .= '<tr id="grid_row_' . $num . '" data-row_id="1">
                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                   style="height:30px"
                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="number" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[' . $num . '][week]" placeholder="only number"
                                                                       value="' . $val->week_no . '"/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 300px;" type="text" required
                                                                       class="form-control "
                                                                       name="course_outline[' . $num . '][topic]" value="' . $val->topic . '"/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[' . $num . '][clos]"
                                                                       id="d_date_1" value="' . $val->cos . '"/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[' . $num . '][delivery]"
                                                                       value="' . $val->delivery_method . '"/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[' . $num . '][assessment]"
                                                                        value="' . $val->assessment_method . '"/>
                                                            </td>
                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                   style="height:30px"
                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                            </td>
                                                        </tr>';
                $num++;
            endforeach;
        } else {
            $html .= '<tr id="grid_row_1" data-row_id="1">
                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                   style="height:30px"
                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="number" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[1][week]" placeholder="only number"
                                                                       value=""/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 300px;" type="text" required
                                                                       class="form-control "
                                                                       name="course_outline[1][topic]" value=""
                                                                />
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[1][clos]"
                                                                       id="d_date_1" value=""/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[1][delivery]"
                                                                       value=""/>
                                                            </td>
                                                            <td>
                                                                <input style="min-width: 100px;" type="text" required
                                                                       class="form-control fpDecimal"
                                                                       name="course_outline[1][assessment]"
                                                                        value=""/>
                                                            </td>
                                                            <td>
                                                                <a onclick="removeRow(this);" title="Remove"
                                                                   style="height:30px"
                                                                   class="btn btn-xs btn-danger" href="javascript:void(0);">Remove</a>
                                                            </td>
                                                        </tr>
';
        }


        return array($html, $courseObj, $clo_data, $cloTab[0]->obe_implementation, $clo_data_head);
    }

    public function courseLearningOutcomes(Request $request){
        $course_id = $request->course_id;

        $courseOutcomes = DB::select("select
ROWIDTOCHAR(ROWID) id,
COURSE_ID,
CO_ID,
CO_DESCRIPTION
from COURSE_OUTCOMES a
where course_id='$course_id'
order by to_number(substr(co_id,instr(co_id,'-')+1)) ");

        $courseCodeTitle = DB::select("select course_code, course_title  from courses where course_id='$course_id'");

        $clo_array = array('CLO-1','CLO-2','CLO-3','CLO-4','CLO-5','CLO-6','CLO-7','CLO-8','CLO-9','CLO-10','CLO-11','CLO-12','CLO-13','CLO-14','CLO-15');

        $html = '<div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                    <div class="col-md-6">Course Code: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_code.'</span></div>
                    <div class="col-md-6">Course Title: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_title.'</span></div>
                    <form id="coForm">
                        <table id="co_table" class="table table-striped table-bordered table-sm " style="text-align: center;">
                            <thead>
                            <tr style="background: black; color: white">
                                <td>CLO</td>
                                <td>Learning Outcomes</td>
                                <td>Action</td>
                            </tr>
                            </thead>
                            <tbody>';

        $i = 0;
        foreach ($courseOutcomes as $row){
            $html .= '<tr>
                          <td>
                            <select name="course_outcomes[co_id]['.$i.']" id="course_outcomes_sele'.$i.'" class="form-control clo_cus" style="width: 100px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                                    if($ca == $row->co_id){
                                        $html .= 'selected';
                                    } else {
                                        $html .= '';
                                    }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td style="width: 70%">
                            <input type="text" class="form-control clo_cus" data-rowid="'.$row->id.'" id="course_outcomes_'.$i.'" name="course_outcomes[co_desc]['.$i.']" value="'.$row->co_description.'">
                          </td>
                          <td><a href="javascript:" class="form-control btn-danger mt-1" onclick="co_delRow(\''.$row->id.'\');">Delete</a></td>
                      </tr>';
            $i++;
        }

                         $html .='<tr>
                                    <td colspan="3">&nbsp;</td>
                                  </tr>
                                  <tr>
                                    <td></td>
                                    <td colspan="2" style="text-align: right;">
                                        <input type="hidden" name="co_course_id" id="co_course_id" value="'.$course_id.'">
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_ac()">Apply Changes</a>
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_addRow()">Add Outcome (CO)</a>
                                    </td>
                                  </tr>
                             </tbody>
                        </table>
                        </form>
                    </div>';

        return $html;
    }


    public function courseLearningOutcomesStore(Request $request){
        $formData = $request->formData;
        $co_course_id = $request->co_course_id;

        $dept=DB::select("select offer.department_id,dept.obe_type from all_offerings offer,departments dept where offer.course_id='" . $co_course_id . "' and dept.department_id=offer.department_id ");

        $PLO=DB::select("select * from po_description where po_type='".$dept[0]->obe_type."'");
        $ploCount = count($PLO);

        usort($PLO, function($a, $b) {
            return intval(substr($a->po_id, 4)) - intval(substr($b->po_id, 4));
        });

        foreach($formData as $fd){

            $rowid = $fd['keyArrat'];
            $cloName = $fd['cloName'];
            $cloDesc = $fd['cloDesc'];

            if(strlen($rowid) > 1){
                DB::statement("update COURSE_OUTCOMES set CO_ID = '$cloName', CO_DESCRIPTION = '$cloDesc' where rowid = '$rowid' and course_id = '$co_course_id'  ");
            } else {
                DB::statement("insert into COURSE_OUTCOMES (COURSE_ID, CO_ID, CO_DESCRIPTION) values ('".$co_course_id."', '".$cloName."', '".$cloDesc."') ");
            }

        }

        $courseOutcomes = DB::select("select
ROWIDTOCHAR(ROWID) id,
COURSE_ID,
CO_ID,
CO_DESCRIPTION
from COURSE_OUTCOMES a
where course_id='$co_course_id'
order by to_number(substr(co_id,instr(co_id,'-')+1)) ");

        $courseCodeTitle = DB::select("select course_code, course_title  from courses where course_id='$co_course_id'");

        $clo_array = array('CLO-1','CLO-2','CLO-3','CLO-4','CLO-5','CLO-6','CLO-7','CLO-8','CLO-9','CLO-10','CLO-11','CLO-12','CLO-13','CLO-14','CLO-15');

        $html = '<div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                    <div class="alert alert-success">Changes saved successfully</div>
                    <div class="col-md-6">Course Code: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_code.'</span></div>
                    <div class="col-md-6">Course Title: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_title.'</span></div>
                    <form id="coForm">
                        <table id="co_table" class="table table-striped table-bordered table-sm " style="text-align: center;">
                            <thead>
                            <tr style="background: black; color: white">
                                <td>CLO</td>
                                <td>Learning Outcomes</td>
                                <td>Action</td>
                            </tr>
                            </thead>
                            <tbody>';

        $i = 0;
        foreach ($courseOutcomes as $row){
            $html .= '<tr>
                          <td>
                            <select name="course_outcomes[co_id]['.$i.']" id="course_outcomes_sele'.$i.'" class="form-control clo_cus" style="width: 100px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->co_id){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td style="width: 70%">
                            <input type="text" class="form-control clo_cus" data-rowid="'.$row->id.'" id="course_outcomes_'.$i.'" name="course_outcomes[co_desc]['.$i.']" value="'.$row->co_description.'">
                          </td>
                          <td><a href="javascript:" class="form-control btn-danger" onclick="co_delRow(\''.$row->id.'\');">Delete</a></td>
                      </tr>';
            $i++;
        }

        $html .='<tr>
                                    <td colspan="3">&nbsp;</td>
                                  </tr>
                                  <tr>
                                    <td></td>
                                    <td colspan="2" style="text-align: right;">
                                        <input type="hidden" name="co_course_id" id="co_course_id" value="'.$co_course_id.'">
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_ac()">Apply Changes</a>
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_addRow()">Add Outcome (CO)</a>
                                    </td>
                                  </tr>
                             </tbody>
                        </table>
                        </form>
                    </div>';


        $clo = DB::select("select course_id,co_id,co_description,
                 PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
                PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
                from course_outcomes
                where  course_id='$co_course_id'
                order by to_number(substr(co_id,instr(co_id,'-')+1))
                ");


        $clo_data = '';
        foreach ($clo as $row){
            $clo_data .= '<tr>
                                <td>'.$row->co_id.'</td>
                                <td style="text-align: left">'.$row->co_description.'</td>';


            if($ploCount != 10){
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>
                                <td>'.$row->po11domainid.'</td>
                                <td>'.$row->po12domainid.'</td>';
            } else {
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>';
            }


            $clo_data .= '</tr>';
        }


        $clo_data .= '<tr>
                            <td colspan="2" style="text-align: left"><a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bloomModal" class="model_img img-responsive">View Bloom Taxonomy</a></td>
                            <td></td>
                            <td></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="lo" data-toggle="modal" data-target=".learning_outcome" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseOutcomesData(\''.$co_course_id.'\')">Add / Edit Learning Outcomes</a></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="cloplo" data-toggle="modal" data-target=".cloplomapping" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseCoPoMappingData(\''.$co_course_id.'\')">Add / Edit CLO To PLO Mapping</a></td>
                        </tr>';

        return array($html, $clo_data);

        //return $html;


    }


    public function courseLearningOutcomesDelete(Request $request){

        $rowid = $request->id;
        $co_course_id = $request->co_course_id;

        if($rowid != 'blank'){
            DB::delete("delete from COURSE_OUTCOMES where rowid = '$rowid' and course_id = '$co_course_id'  ");
        }


        $dept=DB::select("select offer.department_id,dept.obe_type from all_offerings offer,departments dept where offer.course_id='" . $co_course_id . "' and dept.department_id=offer.department_id ");


        $PLO=DB::select("select * from po_description where po_type='".$dept[0]->obe_type."'");
        $ploCount = count($PLO);

        usort($PLO, function($a, $b) {
            return intval(substr($a->po_id, 4)) - intval(substr($b->po_id, 4));
        });

        $courseOutcomes = DB::select("select
ROWIDTOCHAR(ROWID) id,
COURSE_ID,
CO_ID,
CO_DESCRIPTION
from COURSE_OUTCOMES a
where course_id='$co_course_id'
order by to_number(substr(co_id,instr(co_id,'-')+1)) ");

        $courseCodeTitle = DB::select("select course_code, course_title  from courses where course_id='$co_course_id'");

        $clo_array = array('CLO-1','CLO-2','CLO-3','CLO-4','CLO-5','CLO-6','CLO-7','CLO-8','CLO-9','CLO-10','CLO-11','CLO-12','CLO-13','CLO-14','CLO-15');

        $html = '<div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                    <div class="col-md-6">Course Code: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_code.'</span></div>
                    <div class="col-md-6">Course Title: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_title.'</span></div>
                    <div class="alert alert-danger">Record deleted successfully</div>
                    <form id="coForm">
                        <table id="co_table" class="table table-striped table-bordered table-sm " style="text-align: center;">
                            <thead>
                            <tr style="background: black; color: white">
                                <td>CLO</td>
                                <td>Learning Outcomes</td>
                                <td>Action</td>
                            </tr>
                            </thead>
                            <tbody>';

        $i = 0;
        foreach ($courseOutcomes as $row){
            $html .= '<tr>
                          <td>
                            <select name="course_outcomes[co_id]['.$i.']" id="course_outcomes_sele'.$i.'" class="form-control clo_cus" style="width: 100px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->co_id){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td style="width: 70%">
                            <input type="text" class="form-control clo_cus" data-rowid="'.$row->id.'" id="course_outcomes_'.$i.'" name="course_outcomes[co_desc]['.$i.']" value="'.$row->co_description.'">
                          </td>
                          <td><a href="javascript:" class="form-control btn-danger" onclick="co_delRow(\''.encrypt($row->id).'\');">Delete</a></td>
                      </tr>';
            $i++;
        }

        $html .='<tr>
                                    <td colspan="3">&nbsp;</td>
                                  </tr>
                                  <tr>
                                    <td></td>
                                    <td colspan="2" style="text-align: right;">
                                        <input type="hidden" name="co_course_id" id="co_course_id" value="'.encrypt($co_course_id).'">
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_ac()">Apply Changes</a>
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="co_addRow()">Add Outcome (CO)</a>
                                    </td>
                                  </tr>
                             </tbody>
                        </table>
                        </form>
                    </div>';



        $clo = DB::select("select course_id,co_id,co_description,
                 PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
                PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
                from course_outcomes
                where  course_id='$co_course_id'
                order by to_number(substr(co_id,instr(co_id,'-')+1))
                ");


        $clo_data = '';
        foreach ($clo as $row){
            $clo_data .= '<tr>
                                <td>'.$row->co_id.'</td>
                                <td style="text-align: left">'.$row->co_description.'</td>';


            if($ploCount != 10){
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>
                                <td>'.$row->po11domainid.'</td>
                                <td>'.$row->po12domainid.'</td>';
            } else {
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>';
            }


            $clo_data .= '</tr>';
        }


        $clo_data .= '<tr>
                            <td colspan="2" style="text-align: left"><a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bloomModal" class="model_img img-responsive">View Bloom Taxonomy</a></td>
                            <td></td>
                            <td></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="lo" data-toggle="modal" data-target=".learning_outcome" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseOutcomesData(\''.$co_course_id.'\')">Add / Edit Learning Outcomes</a></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="cloplo" data-toggle="modal" data-target=".cloplomapping" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseCoPoMappingData(\''.$co_course_id.'\')">Add / Edit CLO To PLO Mapping</a></td>
                        </tr>';

        return array($html, $clo_data);
        //return $html;

    }




    public function courseCoPoMapping(Request $request){
        $course_id = $request->course_id;


        $dept=DB::select("select offer.department_id,dept.obe_type from all_offerings offer,departments dept where offer.course_id='" . $course_id . "' and dept.department_id=offer.department_id ");

        //$PLO=DB::select("select count(*) as po from po_description where po_type='".$dept[0]->obe_type."'");
        $PLO=DB::select("select * from po_description where po_type='".$dept[0]->obe_type."'");
        $ploCount = count($PLO);

        usort($PLO, function($a, $b) {
            return intval(substr($a->po_id, 4)) - intval(substr($b->po_id, 4));
        });

        $courseOutcomes = DB::select("select
ROWIDTOCHAR(ROWID) id,
COURSE_ID,
CO_ID,
CO_DESCRIPTION,
PO1DOMAINID,PO2DOMAINID,PO3DOMAINID,PO4DOMAINID,PO5DOMAINID,PO6DOMAINID,
PO7DOMAINID,PO8DOMAINID,PO9DOMAINID,PO10DOMAINID,PO11DOMAINID,PO12DOMAINID
from COURSE_OUTCOMES a
where course_id='$course_id'
order by to_number(substr(co_id,instr(co_id,'-')+1)) ");

        $courseCodeTitle = DB::select("select course_code, course_title  from courses where course_id='$course_id'");

        $clo_array = array('C1','C2','C3','C4','C5','C6','A1','A2','A3','A4','A5','P1','P2','P3','P4','P5','P6','P7');

        $html = '<div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                    <div class="col-md-6">Course Code: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_code.'</span></div>
                    <div class="col-md-6">Course Title: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_title.'</span></div>
                    <form id="coForm">
                        <table id="co_table" class="table table-striped table-bordered table-sm " style="text-align: center; font-size: 11px;">
                            <thead>
                            <tr style="background: black; color: white">
                                <td>CLO</td>
                                <td>Learning Outcomes</td>';


                                  /*for ($i = 1; $i <= $PLO[0]->po; $i++) {
            $html .= '      <td>PLO'.$i.'</td>';
        }*/

        foreach ( $PLO as $prow ){
            $html .= '<td title="'.$prow->po_domain.'">'.$prow->po_id.'</td>';
        }

        $html .= '  </tr>
                            </thead>
                            <tbody>';

        $i = 0;

        foreach ($courseOutcomes as $row) {
            $html .= '<tr class="get_data">
                          <td>' . $row->co_id . '</td>
                          <td style="width: 20%">' . $row->co_description . '</td>';





if($ploCount==10){

    $add_value = array (
        'PLO1' => $row->po1domainid,
        'PLO2' => $row->po2domainid,
        'PLO3' => $row->po3domainid,
        'PLO4' => $row->po4domainid,
        'PLO5' => $row->po5domainid,
        'PLO6' => $row->po6domainid,
        'PLO7' => $row->po7domainid,
        'PLO8' => $row->po8domainid,
        'PLO9' => $row->po9domainid,
        'PLO10' => $row->po10domainid
    );


}else{

    $add_value = array (
        'PLO1' => $row->po1domainid,
        'PLO2' => $row->po2domainid,
        'PLO3' => $row->po3domainid,
        'PLO4' => $row->po4domainid,
        'PLO5' => $row->po5domainid,
        'PLO6' => $row->po6domainid,
        'PLO7' => $row->po7domainid,
        'PLO8' => $row->po8domainid,
        'PLO9' => $row->po9domainid,
        'PLO10' => $row->po10domainid,
        'PLO11' => $row->po11domainid,
        'PLO12' => $row->po12domainid
    );
}
            foreach ($add_value as $dv) {

                $html .= '<td>
                                <select name="" class=" clo_plo" data-rowid="' . $row->id . '" style="width: 40px;">
                                    <option value=""></option>';

                foreach ($clo_array as $ca) {
                    $html .= '<option value="' . $ca . '" ';
                    if ($ca == $dv) {
                        $html .= 'selected';
                    } else {
                        $html .= '';
                    }
                    $html .= '>' . $ca . '</option>';
                }

                $html .= '</select>
                              </td>';
            }

            $html .=        '</tr>';

            $i++;
        }


        $html .='<tr>
                                    <td colspan="14">&nbsp;</td>
                                  </tr>
                                  <tr>
                                    <td></td>
                                    <td colspan="14" style="text-align: right;">
                                        <input type="hidden" name="co_course_id" id="co_course_id" value="'.$course_id.'">
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="cloplo_ac()">Apply Changes</a>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Cognitive (Knowledge & Understanding):</strong>  C1-Remembring    C2-Understanding    C3-Applying    C4-Analyzing    C5-Valuing    C6-Creating</td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Affective (Attitudes and Values):</strong>   A1-Receiving   A2-Responding    A3-Valuing    A4-Organization    A5-Intrnalization</td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Psychomotor (skills):</strong>   P1-Perception    P2-Set    P3-Guided Response    P4-Mechanism    P5-Complete Overt Response    P6-Adaptation    P7-Organization</td>
                                  </tr>
                             </tbody>
                        </table>
                        </form>
                    </div>';

        return $html;
    }


    public function courseCoPoMappingStore(Request $request){
        $formData = $request->formData;
        $co_course_id = $request->co_course_id;

        foreach($formData as $fd){

            $rowid = $fd['rowid'];

            $setClauses = [];
            foreach ($fd['selectValues'] as $key => $value){
                $column = "PO" . ($key + 1) . "DOMAINID";
                $setClauses[] = "$column = '" . ($value ?: '') . "'";
            }

            $setPart = implode(', ', $setClauses);

            DB::statement("update COURSE_OUTCOMES set $setPart WHERE rowid = '$rowid' AND course_id = '$co_course_id' ");

        }


        $dept=DB::select("select offer.department_id,dept.obe_type from all_offerings offer,departments dept where offer.course_id='" . $co_course_id . "' and dept.department_id=offer.department_id ");


        $PLO=DB::select("select * from po_description where po_type='".$dept[0]->obe_type."'");
        $ploCount = count($PLO);

        usort($PLO, function($a, $b) {
            return intval(substr($a->po_id, 4)) - intval(substr($b->po_id, 4));
        });

        $courseOutcomes = DB::select("select
ROWIDTOCHAR(ROWID) id,
COURSE_ID,
CO_ID,
CO_DESCRIPTION,
PO1DOMAINID,PO2DOMAINID,PO3DOMAINID,PO4DOMAINID,PO5DOMAINID,PO6DOMAINID,
PO7DOMAINID,PO8DOMAINID,PO9DOMAINID,PO10DOMAINID,PO11DOMAINID,PO12DOMAINID
from COURSE_OUTCOMES a
where course_id='$co_course_id'
order by to_number(substr(co_id,instr(co_id,'-')+1)) ");

        $courseCodeTitle = DB::select("select course_code, course_title  from courses where course_id='$co_course_id'");

        $clo_array = array('C1','C2','C3','C4','C5','C6','A1','A2','A3','A4','A5','P1','P2','P3','P4','P5','P6','P7');

        $html = '<div class="table-responsive form-group col-md-12" style="margin-top: 1rem;">
                    <div class="col-md-6">Course Code: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_code.'</span></div>
                    <div class="col-md-6">Course Title: <span style="color: #00c292;">'.$courseCodeTitle[0]->course_title.'</span></div>
                    <div class="alert alert-success">Changes saved successfully</div>
                    <form id="coForm">
                        <table id="co_table" class="table table-striped table-bordered table-sm " style="text-align: center; font-size: 11px;">
                            <thead>
                            <tr style="background: black; color: white">
                                <td>CLO</td>
                                <td>Learning Outcomes</td>
                                <td>PLO1</td>
                                <td>PLO2</td>
                                <td>PLO3</td>
                                <td>PLO4</td>
                                <td>PLO5</td>
                                <td>PLO6</td>
                                <td>PLO7</td>
                                <td>PLO8</td>
                                <td>PLO9</td>
                                <td>PLO10</td>
                                <td>PLO11</td>
                                <td>PLO12</td>
                            </tr>
                            </thead>
                            <tbody>';

        $i = 0;
        foreach ($courseOutcomes as $row){
            $html .= '<tr class="get_data">
                          <td>'.$row->co_id.'</td>
                          <td style="width: 20%">'.$row->co_description.'</td>
                          <td>
                            <select name="" class=" clo_plo" data-rowid="'.$row->id.'" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po1domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po2domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po3domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po4domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po5domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po6domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po7domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po8domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po9domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po10domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po11domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                          <td>
                            <select name="" class=" clo_plo" style="width: 40px;">
                                <option value=""></option>';

            foreach ($clo_array as $ca){
                $html .=            '<option value="'.$ca.'" ';
                if($ca == $row->po12domainid){
                    $html .= 'selected';
                } else {
                    $html .= '';
                }
                $html .= '>'.$ca.'</option>';
            }

            $html .=        '</select>
                          </td>
                      </tr>';
            $i++;
        }

        $html .='<tr>
                                    <td colspan="14">&nbsp;</td>
                                  </tr>
                                  <tr>
                                    <td></td>
                                    <td colspan="14" style="text-align: right;">
                                        <input type="hidden" name="co_course_id" id="co_course_id" value="'.$co_course_id.'">
                                        <a href="javascript:" class="form-control btn-dark" style="color: white;" onclick="cloplo_ac()">Apply Changes</a>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Cognitive (Knowledge & Understanding):</strong>  C1-Remembring    C2-Understanding    C3-Applying    C4-Analyzing    C5-Valuing    C6-Creating</td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Affective (Attitudes and Values):</strong>   A1-Receiving   A2-Responding    A3-Valuing    A4-Organization    A5-Intrnalization</td>
                                  </tr>
                                  <tr>
                                    <td colspan="14" style="text-align: left; color: #800000; font-size: 13px;"><strong>Psychomotor (skills):</strong>   P1-Perception    P2-Set    P3-Guided Response    P4-Mechanism    P5-Complete Overt Response    P6-Adaptation    P7-Organization</td>
                                  </tr>
                             </tbody>
                        </table>
                        </form>
                    </div>';


        $clo = DB::select("select course_id,co_id,co_description,
                 PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
                PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
                from course_outcomes
                where  course_id='$co_course_id'
                order by to_number(substr(co_id,instr(co_id,'-')+1))
                ");


        $clo_data = '';
        foreach ($clo as $row){
            $clo_data .= '<tr>
                                <td>'.$row->co_id.'</td>
                                <td style="text-align: left">'.$row->co_description.'</td>';


            if($ploCount != 10){
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>
                                <td>'.$row->po11domainid.'</td>
                                <td>'.$row->po12domainid.'</td>';
            } else {
                $clo_data .= '<td>'.$row->po1domainid.'</td>
                                <td>'.$row->po2domainid.'</td>
                                <td>'.$row->po3domainid.'</td>
                                <td>'.$row->po4domainid.'</td>
                                <td>'.$row->po5domainid.'</td>
                                <td>'.$row->po6domainid.'</td>
                                <td>'.$row->po7domainid.'</td>
                                <td>'.$row->po8domainid.'</td>
                                <td>'.$row->po9domainid.'</td>
                                <td>'.$row->po10domainid.'</td>';
            }


            $clo_data .= '</tr>';
        }


        $clo_data .= '<tr>
                            <td colspan="2" style="text-align: left"><a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bloomModal" class="model_img img-responsive">View Bloom Taxonomy</a></td>
                            <td></td>
                            <td></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="lo" data-toggle="modal" data-target=".learning_outcome" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseOutcomesData(\''.$co_course_id.'\')">Add / Edit Learning Outcomes</a></td>
                            <td colspan="5"><a href="#" class="btn btn-primary btn-sm" id="cloplo" data-toggle="modal" data-target=".cloplomapping" class="model_img img-responsive" data-course-id="'.$co_course_id.'" onclick="courseCoPoMappingData(\''.$co_course_id.'\')">Add / Edit CLO To PLO Mapping</a></td>
                        </tr>';

        return array($html, $clo_data);

    }



    public function courseContentPost(Request $request)
    {
        try {
            DB::beginTransaction();

            $input = $request->all();
            $data = DB::statement("UPDATE courses
SET COURSE_OBJECTIVES = '" . $input['course_objective'] . "', COURSE_TOPICS = '" . $input['course_topics_major'] . "',RECOMENDED_BOOKS = '" . $input['recommended_books'] . "'
,DELIVERY_METHODS='" . $input['delivery_methods'] . "',ASSESSMENT_METHODS = '" . $input['assessment_methods'] . "'
WHERE course_id='" . $input['course_id'] . "' ");


            DB::commit();

            return redirect('/managing/course/content');

        }catch (\Exception $e) {
            DB::rollBack();

            return redirect('/managing/course/content');
        }

    }

    public function courseOutlinePost(Request $request)
    {

        $input = $request->all();
        $delete_all = DB::delete("DELETE FROM course_outline WHERE course_id='" . $input['course_id'] . "' ");
        if (!empty($input['course_outline'])) {

            foreach ($input['course_outline'] as $val) {
                $post['course_id'] = $input['course_id'];
                $post['week_no'] = $val['week'];
                $post['topic'] = $val['topic'];
                $post['cos'] = $val['clos'];
                $post['delivery_method'] = $val['delivery'];
                $post['assessment_method'] = $val['assessment'];
                $data = DB::table('course_outline')->insert($post);
            }
        }
        return redirect('/managing/course/content');
    }

    public function courseReportPost(Request $request)
    {

        $course_id = $request->get('id');

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Course Profile');
        PDF::SetSubject('Course Profile');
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
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        //PDF::Text(2, 3, "Emp No: HU/EP/".$emp->emp_id);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(73, 11, "In Pursuit of Excellence");

        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(88, 19, "Course Profile");

        $course_detail = DB::select("select
 COURSE_ID,
 COURSE_TITLE||' ('||credit_hrs||' CH)' as COURSE_TITLE,
 CREDIT_HRS,
 COURSE_TYPE,
 COURSE_DESCRIPTION,
 COURSE_STATUS,
 FACULTY_ID,
 COURSE_CODE,
 COURSE_OBJECTIVES,
 COURSE_TOPICS,
 RECOMENDED_BOOKS,
 DELIVERY_METHODS,
 ASSESSMENT_METHODS,
 CONTACT_HRS
 from courses a
 where course_id='$course_id'");

        $col_query = DB::select("select co_id,co_description,course_id as course_id1,
  PO1DOMAINID,
  PO2DOMAINID,
  PO3DOMAINID,
  PO4DOMAINID,
  PO5DOMAINID,
  PO6DOMAINID,
  PO7DOMAINID,
  PO8DOMAINID,
  PO9DOMAINID,
  PO10DOMAINID,
  PO11DOMAINID,
  PO12DOMAINID,
  PO13DOMAINID,
  PO14DOMAINID,
  PO15DOMAINID
 from course_outcomes
 where course_id='$course_id'");

        $lecture = DB::select("select * from course_outline
 where course_id='$course_id'");


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 25, "Campus: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(35, 25, "Campus Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 30, "Faculty: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(35, 30, "Faculty Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 35, "Course Title: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(35, 35, "Course Title Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 40, "Pre-requisites: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(35, 40, "Pre-requisites Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 45, "Instructor: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(35, 45, "Instructor Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 55, "Course Objectives: ");

        PDF::SetFont('helvetica', 'R', 10);
        $html1 =  nl2br($course_detail[0]->course_objectives);

        PDF::writeHTML($html1, true, false, true, false, '');

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 70, "Course Topics / Major Contents: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(5, 75, "Course Topics / Major Contents Name");

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 85, "Recomended Books: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(5, 90, "Recomended Books Name");


        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="3" style="font-size: 12px; font-weight: bold;">Course Learning Outcomes (CLOs)</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>CLOs</strong></td>
      <td><strong>CLO Description</strong></td>
      <td><strong>PLOs</strong></td>
      </tr>';


        $designation .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 100, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 120, "Delivery Methods: ");

        PDF::SetFont('helvetica', 'R', 10);
        PDF::Text(5, 125, "Delivery Methods Name");

        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="10" style="font-size: 12px; font-weight: bold;">CLOs Assessment Mechanism & Grading Policy</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Assessment Method </strong></td>
      <td><strong>Marks (%)</strong></td>
      <td><strong>CLO-1 (%)</strong></td>
      <td><strong>CLO-2 (%)</strong></td>
      <td><strong>CLO-3 (%)</strong></td>
      <td><strong>CLO-4 (%)</strong></td>
      <td><strong>CLO-5 (%)</strong></td>
      <td><strong>CLO-6 (%)</strong></td>
      <td><strong>CLO-7 (%)</strong></td>
      <td><strong>CLO-8 (%)</strong></td>
      </tr>';

        $designation .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 140, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        $designation = '<table border="1" cellpadding="3">
<tr>
<td colspan="3" style="font-size: 12px; font-weight: bold;">Lecture Breakdown</td>
</tr>
    <tr style="font-size: 10px;">
     <td><strong>Week</strong></td>
      <td><strong>Topic</strong></td>
      <td><strong> Lab Topic</strong></td>
      </tr>';

        $designation .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 170, $designation, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-Course-Profile.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }
}
