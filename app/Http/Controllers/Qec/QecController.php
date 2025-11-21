<?php

namespace App\Http\Controllers\Qec;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;

class QecController extends Controller
{
    public function listProgressReview()
    {
        $list = DB::select("select ROWIDTOCHAR(rowid) as id, emp_id,(select emp_name from employees d where a.emp_id=d.emp_id) EMP_NAME,
       RESEARCH_START_DATE,
       PRINCIPAL_SUPERVISOR_COMMENTS,
       CO_SUP_1,
       CO_SUP_2,
       HOD_COMMENTS,
       PROFORMA_ID
         from PROFORMA_4_PROGRESS_REVIEW a ");

        return view("qec.progress_review.list_progress_review")->with(['list' => $list]);
    }

    public function addReview()
    {
        return view("qec.progress_review.review_form");
    }

    public function saveReview(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $post['ADMISSION_DATE'] = $request->input('admissionDate');
        $post['RESEARCH_START_DATE'] = $request->input('researchSD');
        $post['COURSEWORK_COMP_DATE'] = $request->input('courseworkCD');
        $post['NUMBER_OF_CREDIT_HRS_COMPLETED'] = $request->input('creditHrs');
        $post['SYNOPSIS_DATE'] = $request->input('synopsisDate');
        $post['CPGA_SECURED'] = $request->input('cgpa');
        $post['PROGRESS_DETAILS'] = $request->input('progressDetails');
        $post['COMMENTS_ON_SUPERVISION'] = $request->input('supervision');
        $post['PLAN_NEXT_6_MONTHS'] = $request->input('sixMonth');
        $post['COMMENTS_ON_TRAINING'] = $request->input('training');
        $post['ACCESS_TO_EQUIP'] = $request->input('accessEquip');
        $post['RESEACH_MATERIAL_AVAILIBILITY'] = $request->input('material');
        $post['EMP_ID'] =  $userprofile->emp_id;

        DB::table('PROFORMA_4_PROGRESS_REVIEW')->insert($post);

        return redirect('/list/progress/review')->with('status', 'Review created successfully');
    }

    public function editReview(Request $request)
    {
        $id = $request->id;

        $select = DB::table('PROFORMA_4_PROGRESS_REVIEW')
            ->select('*')
            ->where('rowid', '=', $id)
            ->first();

        return view("qec.progress_review.review_form_edit")->with(['record' => $select]);
    }

    public function updateReview(Request $request)
    {
        $rowId = $request->input('rowId');
        $post['ADMISSION_DATE'] = $request->input('admissionDate');
        $post['RESEARCH_START_DATE'] = $request->input('researchSD');
        $post['COURSEWORK_COMP_DATE'] = $request->input('courseworkCD');
        $post['NUMBER_OF_CREDIT_HRS_COMPLETED'] = $request->input('creditHrs');
        $post['SYNOPSIS_DATE'] = $request->input('synopsisDate');
        $post['CPGA_SECURED'] = $request->input('cgpa');
        $post['PROGRESS_DETAILS'] = $request->input('progressDetails');
        $post['COMMENTS_ON_SUPERVISION'] = $request->input('supervision');
        $post['PLAN_NEXT_6_MONTHS'] = $request->input('sixMonth');
        $post['COMMENTS_ON_TRAINING'] = $request->input('training');
        $post['ACCESS_TO_EQUIP'] = $request->input('accessEquip');
        $post['RESEACH_MATERIAL_AVAILIBILITY'] = $request->input('material');

        DB::update("UPDATE PROFORMA_4_PROGRESS_REVIEW SET ADMISSION_DATE = '" . $post['ADMISSION_DATE'] . "', RESEARCH_START_DATE = '" . $post['RESEARCH_START_DATE'] . "',
       COURSEWORK_COMP_DATE = '" . $post['COURSEWORK_COMP_DATE'] . "', NUMBER_OF_CREDIT_HRS_COMPLETED = '" . $post['NUMBER_OF_CREDIT_HRS_COMPLETED'] . "',
       SYNOPSIS_DATE = '" . $post['SYNOPSIS_DATE'] . "', CPGA_SECURED = '" . $post['CPGA_SECURED'] . "', PROGRESS_DETAILS = '" . $post['PROGRESS_DETAILS'] . "',
       COMMENTS_ON_SUPERVISION = '" . $post['COMMENTS_ON_SUPERVISION'] . "', PLAN_NEXT_6_MONTHS = '" . $post['PLAN_NEXT_6_MONTHS'] . "',
       COMMENTS_ON_TRAINING = '" . $post['COMMENTS_ON_TRAINING'] . "', ACCESS_TO_EQUIP = '" . $post['ACCESS_TO_EQUIP'] . "', RESEACH_MATERIAL_AVAILIBILITY = '" . $post['RESEACH_MATERIAL_AVAILIBILITY'] . "'
       WHERE ROWIDTOCHAR(rowid) = '" . $rowId . "'");

        return redirect('/list/progress/review')->with('status', 'Review updated successfully');
    }


    public function courseEvaluationParameters()
    {
        return view("qec.course_evaluation_parameters.course_evaluation_parameters");
    }


    public function ctTeReport(Request $request)
    {
        $project = DB::table('projects')->select('project_id', 'project')->where('enable_flag', '=', 'Y')->get();
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->where('enable_flag', '=', 'Y')->get();
        $departments = DB::table('departments')->select('department_id', 'department_name')->where('enable_flag', '=', 'Y')->get();

        if ($request->input('ceReport') == 'ceReport') {

            $input = $request->all();
            $class_offer_type = $input['class_offer_type'] . $input['year'];
            $project_id = $input['project_id'];
            $faculty = $input['faculty_id'];
            //$department = $input['department_id'];

            $programType = DB::select("select er.student_id, er.student_name, er.project_id, er.faculty_id, er.department_id, er.status AS mStatus,
            es.status AS cStatus
            from STUDENTS_ENROLLMENT_REPORT er, std_course_eva_statistics es
            where
            er.CLASS_OFFER_TYPE = '" . $class_offer_type . "'
            and er.PROJECT_ID = '" . $project_id . "'
            and er.FACULTY_ID = '" . $faculty . "'
            and er.student_id = es.student_id
            order by er.student_name ASC
            ");

            return view("qec.ce_te_report.ce_te_att_report")->with(['project' => $project, 'faculties' => $faculties, 'departments' => $departments, 'programType' => $programType]);
        } else {

            return view("qec.ce_te_report.ce_te_att_report")->with(['project' => $project, 'faculties' => $faculties, 'departments' => $departments]);
        }
    }

    public function ctTeReportPost(Request $request)
    {
        $input = $request->all();
        $class_offer_type = $input['class_offer_type'] . $input['year'];
        $project = $input['project_id'];
        $faculty = $input['faculty_id'];
        //$department = $input['department_id'];

        $programType = DB::select("select er.student_id, er.student_name, er.project_id, er.faculty_id, er.department_id, er.status AS mStatus,
       es.status AS cStatus
        from STUDENTS_ENROLLMENT_REPORT er, std_course_eva_statistics es
        where
        er.CLASS_OFFER_TYPE = '" . $class_offer_type . "'
        and er.PROJECT_ID = '" . $project . "'
        and er.FACULTY_ID = '" . $faculty . "'
        and er.student_id = es.student_id
        order by er.student_name ASC
        ");

        //$course_reg=DB::table('student_course_registeration')->select('*')->where('student_id','2886-2022')->count();
        //dd($programType);
        //$qec_question=38;
        // dd($qec_question);
        //$tot=$course_reg * $qec_question;
        //dd($tot);
        /*$qec=DB::select(" select ser.student_id,ser.class_offer_type,ser.student_name,ser.project,ser.project_id,ser.faculty,
                                    ser.faculty_id,ser.department, ser.department_id,ser.program,ser.program_id
        --,ce.given_answer,ce.student_id
                                    from students_enrollment_report ser
                                         --,std_course_evaluation_done ce
                                    where  ser.project_id='".$input['project_id']."' and ser.faculty_id='".$input['faculty_id']."'
                                    and ser.department_id='".$input['department_id']."' and ser.class_offer_type='Fall2022'
                                    --and ser.student_id='2886-2022'
                                   -- and ser.student_id=ce.student_id
                                    --and ce.student_id='2886-2022'
                                    ");*/
        return redirect('/ce/te/report')->with('programType', $programType);
    }

    // Progress Review Report

    public function progress_review_report()
    {
        $data_list = DB::select("SELECT ser.project,ser.program, COUNT(p4pr.program) AS total_attemp,COUNT(ser.program) AS total_count
        FROM students_enrollment_report ser
        LEFT JOIN proforma_4_progress_review p4pr ON ser.program_id = p4pr.program where ser.program_type='Post-Graduate'
        GROUP BY ser.program,ser.project");

        return view('qec.progress_review.progress_review_report', compact('data_list'));
    }

    public function progress_review_faculty_report()
    {
        $data_list = DB::select("SELECT ser.project,ser.faculty, COUNT(p4pr.program) AS total_attemp,COUNT(ser.program) AS total_count
        FROM students_enrollment_report ser
        LEFT JOIN proforma_4_progress_review p4pr ON ser.program_id = p4pr.program where ser.program_type='Post-Graduate'
        GROUP BY ser.faculty,ser.project");

        return view('qec.progress_review.progress_review_faculty_report', compact('data_list'));
    }


    public function addCourseEvaluationParameters()
    {
        return view("qec.course_evaluation_parameters.add_course_evaluation_parameters");
    }

    public function saveCourseEvaluationParameters(Request $request)
    {
        $getLastId = DB::table('std_course_eva_parameters')->select('*')->orderBy('parameter_id', 'DESC')->first();

        $post['parameter_id'] = $getLastId->parameter_id + 1;
        $post['parameter_sno'] = $getLastId->parameter_id + 1;
        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');
        $post['answer_1'] = 5;
        $post['answer_2'] = 4;
        $post['answer_3'] = 3;
        $post['answer_4'] = 2;
        $post['answer_5'] = 1;

        DB::table('std_course_eva_parameters')->insert($post);

        return redirect('/course/evaluation/parameters');
    }

    public function editCourseEvaluationParameters(Request $request)
    {
        $rowId = base64_decode($request->rowid);
        $getLastId = DB::table('std_course_eva_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        return view("qec.course_evaluation_parameters.edit_course_evaluation_parameters")->with(['record' => $getLastId]);
    }

    public function updateCourseEvaluationParameters(Request $request)
    {
        $rowId = $request->input('rowId');

        $getRec = DB::table('std_course_eva_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');

        DB::table('std_course_eva_parameters')->update($post);

        return redirect('/course/evaluation/parameters');
    }

    public function teacherEvaluationParameters()
    {
        return view("qec.course_evaluation_parameters.teacher_evaluation_parameters");
    }

    public function editTeacherEvaluationParameters(Request $request)
    {
        $rowId = base64_decode($request->rowid);

        $getLastId = DB::table('std_teacher_eva_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        return view("qec.course_evaluation_parameters.edit_teacher_evaluation_parameters")->with(['record' => $getLastId]);
    }

    public function updateTeacherEvaluationParameters(Request $request)
    {
        $rowId = $request->input('rowId');

        $getRec = DB::table('std_teacher_eva_parameters')
            ->select('*') > where('rowid', $rowId)->first();

        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');

        DB::table('std_teacher_eva_parameters')->update($post);

        return redirect('/teacher/evaluation/parameters');
    }

    public function addTeacherEvaluationParameters()
    {
        return view("qec.course_evaluation_parameters.add_teacher_evaluation_parameters");
    }

    public function saveTeacherEvaluationParameters(Request $request)
    {
        $getLastId = DB::table('std_teacher_eva_parameters')->select('*')->orderBy('parameter_id', 'DESC')->first();
        $post['parameter_id'] = $getLastId->parameter_id + 1;
        $post['parameter_sno'] = $getLastId->parameter_id + 1;
        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');
        $post['answer_1'] = 5;
        $post['answer_2'] = 4;
        $post['answer_3'] = 3;
        $post['answer_4'] = 2;
        $post['answer_5'] = 1;

        DB::table('std_teacher_eva_parameters')->insert($post);

        return redirect('/teacher/evaluation/parameters');
    }

    public function studentEvaluationStatus()
    {
        return view("qec.course_evaluation_parameters.student_evaluation_status");
    }

    public function studentEvaluationStatusCheck(Request $request)
    {
        $student_id = $request->input('id');

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        $std_header = '<div class="t-Body-title" id="t_Body_title" style="top: 88px;">
                        <div class="t-TabsRegion t-TabsRegion-mod--pill apex-tabs-region js-apex-region"
                            id="R1570039132247568055">
                            <table width="100%">
                                <tbody>
                                    <tr>
                                        <td style="width:10%;">';

        if (isset($student_id)) {
            $student_picture = DB::table('students_pictures')
                ->where('student_id', $student_id)
                ->first();
        }

        if (isset($student_picture)) {

            $std_header .= '<img src="data:image/png;base64, ' . chunk_split(base64_encode($student_picture->pic)) . '"
                                            height="100" width="100"
                                            style="border: 4px solid #CCC;-webkit-border-radius: 50%;">';
        } else {
            $std_header .= '<img style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                                                    src="http://cms.hamdard.edu.pk:8080/apex/r/erasoft/700/files/static/v40/blankpic.png"
                                                    height="85" width="85" alt="Student picture is missing"
                                                    title="Pic">';
        }

        $std_header .= '   </td>
                                        <td>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div align="left" style="color:darkblue; font-size:25px;">';

        if (isset($data->student_name)) {
            $std_header .= '<b>' . $data->student_name . ' S/D O ' . $data->father_name . '</b>
                                                            </div>';
        }

        $std_header .= '                                  </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:maroon;padding:0px;">';

        if (isset($data->class_code_id)) {
            $get_class_code_data = DB::table('main_class_codes')
                ->where('class_code_id', $data->class_code_id)
                ->first();

            if (isset($get_class_code_data)) {
                $class_code_id = $get_class_code_data->class_code_id;
                $class_code = $get_class_code_data->class_code;
                $semester_id = $get_class_code_data->semester_id;
                $project_id = $get_class_code_data->project_id;
            } else {
                $class_code = '';
                $semester_id = '';
                $class_code_id = '';
            }
            $get_semester = DB::table('semesters')
                ->where('semester_id', $semester_id)
                ->first();
            $get_project = DB::table('projects')
                ->where('project_id', $project_id)
                ->first();
        }

        $std_header .= '                               <div align="left">
                                                                <b>';
        $std_header .=                                              isset($class_code) ? $class_code : "";
        if (isset($get_semester)) {
            $std_header .=                                                 '(' . $get_semester->semester_name . ') - ';
        }

        $get_faculty = DB::table('all_student_active_vl')
            ->where('student_id', $student_id)
            ->first();
        if (isset($get_faculty)) {
            $faculty_id = $get_faculty->faculty_id;
            $get_faculty_data = DB::table('faculties')
                ->where('faculty_id', $faculty_id)
                ->first();
            $faculty_name = $get_faculty_data->faculty;
        } else {
            $faculty_name = '';
        }

        if (isset($class_code_id)) {
            $std_header .=    $class_code_id . ' - ';
        } else {
            $std_header .=  "";
        }
        $std_header .=                                              isset($get_project->project) ? $get_project->project : "";
        $std_header .=                                              ' - ' . $faculty_name . '
                                                                </b>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:maroon;padding:0px;">
                                                            <div align="left">
                                                                <b>';
        $std_header .=                                              isset($data->admission_status) ? $data->admission_status : "";
        $std_header .=                                              isset($data->status) ? ' (' . $data->status . ')' : "";
        $std_header .= '                                            Hostel (';
        $std_header .=                                              isset($data->hostel_status) ? $data->hostel_status : "";
        $std_header .=                                              isset($data->hostel_dropped_date) ? date('d-M-Y', strtotime($data->hostel_dropped_date)) : "" . ')';
        $std_header .= '                                                          Transport (';
        $std_header .=                                                           isset($data->transport_status) ? $data->transport_status : "";
        $std_header .=                                                           isset($data->transport_dropped_date) ? date('d-M-Y', strtotime($data->transport_dropped_date)) : "" . ')';
        $std_header .= '       </b>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="t-TabsRegion-items" style="min-height: 0px;">
                                <div class="apex-rds-slider">
                                    <div class="apex-rds-hover left" style="display: none;"><a> <span
                                                class="a-Icon icon-left-chevron"></span> </a></div>
                                    <div class="apex-rds-hover right" style="display: none;"><a> <span
                                                class="a-Icon icon-right-chevron"></span> </a></div>
                                </div>
                                <ul class="t-Tabs t-Tabs--pill a-Tabs" role="tablist"
                                    style="white-space: nowrap; overflow-x: hidden;"></ul>

                            </div>
                        </div>
                    </div>';

        $query = DB::select("select
OFFER_NO,
(select Course_id from course_offering_detail where offer_no=a.offer_no) as Course_ID,
base_course_id,
(select offer_id from course_offering_detail where offer_no=a.offer_no) as Offer_ID,
(select base_offer_id from course_offering_detail where offer_no=a.offer_no) as Base_Offer_ID,
(select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
TRANS_DATE,
(select initcap(course_title) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) course_title,
(select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) as CrHrs,
(select semester_name from semesters where semester_id=a.semester_id) as Semester,
(select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) Lecturar,
case
 when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' then
      'v'
 else
      'x'
end TE,
case
 when std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
      'v'
else
      'x'
end CE,
case
 when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' and std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
      'black'
 else
       'red'
end the_color

from STUDENT_COURSE_REGISTERATION a
where student_id='$student_id' and '$student_id' is not null
and base_offer_id in (select offer_id from active_offerings)
order by decode(substr(offer_type,1,2),'Sp','A'||offer_type,'Su','B'||offer_type,'Fa','C'||offer_type,null,'D') desc,upper(course_title)");


        $result = '<div class="table-responsive m-t-3">
                    <table id="" class="table color-table dark-table"
                        cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Course Title</th>
                                <th>Teacher</th>
                                <th>CE</th>
                                <th>TE</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="4" style="font-weight: 700">' . $query[0]->offer_type . '</td>
                        </tr>';

        foreach ($query as $row) {
            $result .= '    <tr>
                                <td>' . $row->course_title . '</td>
                                <td>' . $row->lecturar . '</td>
                                <td>' . $row->ce . '</td>
                                <td>' . $row->te . '</td>
                            </tr>';
        }

        $result .= '              </tbody>
                    </table>
                </div>';

        return array($result, $std_header);
    }

    public function studentEvaluationReport()
    {
        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
        union all
        select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
        union all
        select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
        union all
        select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

        return view("qec.course_evaluation_parameters.student_evaluation_report")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function studentEvaluationReportCheck(Request $request)
    {
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $program = $request->input('program');

        $query = DB::select("select
        course_id,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        (select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
        offer_id,
        a.offer_no,semester_id,
        (select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
        (select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
        (select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
        'CE Download' Download_CE,
        'TE Download' Download_TE
        from all_offerings a
        where  offer_type='$offer_type'
        and    project_id='$project'
        and    faculty_id='$faculty'
        and    offer_id='$program' and '$program' is not null
        order by teacher,course_title");

        $resultCurrent = '<thead class="bg-success text-white">
                                <tr>
                                    <th class="text-nowrap">Teacher</th>
                                    <th class="text-nowrap">Course Title</th>
                                    <th class="text-nowrap">Offer No</th>
                                    <th class="text-nowrap">Total Stds</th>
                                    <th class="text-nowrap">CE Stds</th>
                                    <th class="text-nowrap">CE Diff</th>
                                    <th class="text-nowrap">CE Download</th>
                                    <th class="text-nowrap">TE Stds</th>
                                    <th class="text-nowrap">TE Diff</th>
                                    <th class="text-nowrap">TE Download</th>
                                    <th class="text-nowrap">Category</th>
                                    <th class="text-nowrap">Semester Id</th>
                                </tr>
                            </thead>
                                <tbody>';
        foreach ($query as $row) {
            $resultCurrent .= '<tr>
                                    <th class="text-nowrap">' . $row->teacher . '</th>
                                    <th class="text-nowrap">' . $row->course_title . '</th>
                                    <th class="text-nowrap"><span class="badge badge-success">' . $row->offer_no . '</span></th>
                                    <th class="text-nowrap">' . $row->total_stds . '</th>
                                    <th class="text-nowrap">' . $row->course_evaluated_stds . '</th>
                                    <th class="text-nowrap">' . ceil($row->total_stds - $row->course_evaluated_stds) . '</th>
                                    <th class="text-nowrap"><a class="btn-sm btn btn-clr" href="/student/evaluation/ce/download/' . $row->offer_no . '/' . $row->course_evaluated_stds . '/' . $offer_type . '/' . $project . '/' . $faculty . '/' . $program . '" target="_blank">' . $row->download_ce . '</a></th>
                                    <th class="text-nowrap">' . $row->teacher_evaluated_stds . '</th>
                                    <th class="text-nowrap">' . ceil($row->total_stds - $row->teacher_evaluated_stds) . '</th>
                                    <th class="text-nowrap"><a class="btn-sm btn btn-clrs" href="/student/evaluation/te/download/' . $row->offer_no . '/' . $row->course_evaluated_stds . '/' . $offer_type . '/' . $project . '/' . $faculty . '/' . $program . '" target="_blank">' . $row->download_te . '</a></th>
                                    <th class="text-nowrap"><span class="teachingBadge">' . $row->category . '</span></th>
                                    <th class="text-nowrap">' . $row->semester_id . '</th>
                                </tr>';
        }

        $resultCurrent .= '</tbody>';

        $array = array(
            'resultCurrent' =>  $resultCurrent
        );

        return $array;
    }

    public function studentEvaluationProgramCheck(Request $request)
    {
        $faculty_id = $request->input('faculty_id');
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');

        $query = DB::select("select
        (select program_short_name from programs where program_id=a.program_id) as program,
        offer_id
        from course_offering A
        where offer_type='$offer_type'
        and   project_id='$project'
        and
        (
        (  program_id in (select program_id from programs where faculty_id='$faculty_id')
        or (program_id in
            (84,91,142,125,59,98,66,1,6,2,132,123,62,63,141,143,140,160,134,93,130,135,169,128,127,126,113,
            139,133,97,42,43,136,57,181,1861)
            and program_id in (select program_id from programs where faculty_id='$faculty_id') )
        )
        )
        order by upper(program)");

        $pro = '<option value="">Choose a Program</option>';
        foreach ($query as $p) {
            $pro .= '<option value="' . $p->offer_id . '">' . $p->program . '</option>';
        }

        return $pro;
    }

    public function studentEvaluationCeDownload(Request $request)
    {
        $offer_no = $request->offer_no;
        $reg_std = $request->reg_std;

        $offer_type = $request->offer_type;
        $project = $request->project;
        $faculty = $request->faculty;
        $program = $request->program;

        $query = DB::select("select
        course_id,
        (select project from projects where project_id = a.project_id) as project,
        (select faculty from faculties where faculty_id = a.faculty_id) as faculty,
        (select program_name from programs where program_id = a.program_id) as program,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        (select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
        offer_id,
        a.offer_no,semester_id,
        (select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
        (select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
        (select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
        'CE Download' Download_CE,
        'TE Download' Download_TE
        from all_offerings a
        where  offer_type='$offer_type'
        and    project_id='$project'
        and    faculty_id='$faculty'
        and    offer_no='$offer_no'
        and    offer_id='$program' and '$program' is not null
        order by teacher,course_title");

        $ceReport = DB::select("select category,category_sno,emp_id,offer_no,
        (select count(distinct student_id) from student_course_reg_report where offer_no=a.offer_no) as Reg_students,
        course_id,
        (select course_title from courses where course_id=a.course_id) as Course_title,
        parameter_id,
        count(decode(given_answer,5,1,null)) as Strongly_Agree,
        count(decode(given_answer,4,1,null)) as Agree,
        count(decode(given_answer,3,1,null)) as Uncertain,
        count(decode(given_answer,2,1,null)) as Disagree,
        count(decode(given_answer,1,1,null)) as Strongly_Disagree,
        trim(parameter) Parameter,round((sum(given_answer)/(count(*)*5))*100) as per
        from std_course_evaluation_done a
        where type='Radio Button'
        and offer_no='$offer_no'
        group by category,category_sno,trim(parameter),parameter_id,emp_id,course_id,offer_no
        order by parameter_id ASC");



        // Set Document Information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Course Evaluation Statistics - ' . $offer_type);
        PDF::SetSubject('Course Evaluation Statistics');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //        $image = url("/public/hr_emp_official_image/avatar.png");
        //
        //        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        //        $imageContent = file_get_contents($img_base64_encoded);
        //        $path = tempnam(sys_get_temp_dir(), 'prefix');
        //
        //        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(265, 2, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(275, 2, date('d-M-y'));


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Reg. Stds: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(18, 3, $ceReport[0]->reg_students);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 13, $query[0]->project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 18, $query[0]->program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(210, 6, $query[0]->course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(240, 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(230, 16, $query[0]->teacher);

        $logo = 'http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg';
        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = 'http://ums.hamdard.edu.pk//public/assets/images/logo-hu-20.jpg';
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $query[0]->faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Course Evaluation Statistics - " . $offer_type);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(3, 23, 294, 23, $style7);

        $lastSemesterAndClassCode = null;
        $record = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 11px;">
                     <tr>
                        <th width="30" align="center"><strong>PID</strong></th>
                        <th width="630"><strong>Parameter Category</strong></th>
                        <th width="40" align="center"><strong>Turn Out %</strong></th>
                        <th width="55" align="center"><strong>Strongly Agree A</strong></th>
                        <th width="55" align="center"><strong>Agree <br> B</strong></th>
                        <th width="65" align="center"><strong>Uncertain C</strong></th>
                        <th width="60" align="center"><strong>Disagree D</strong></th>
                        <th width="60" align="center"><strong>Strongly Disagree E</strong></th>
                        <th width="40" align="center"><strong>Para PID %age</strong></th>
                    </tr>';

        foreach ($ceReport as $programName) {

            $semesterAndClassCode = $programName->category;

            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {
                $record .= '<tr>
                                <td colspan="2" style="font-weight:700; text-align: center"><strong>' . $semesterAndClassCode . '</strong></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>';
                $i = 1;
                foreach ($ceReport as $row) {
                    if ($row->category == $semesterAndClassCode) {
                        $record .= '<tr>
                                        <td align="center">' . $i . '</td>
                                        <td>' . $row->parameter . '</td>
                                        <td align="center">100%</td>
                                        <td align="center">' . $row->strongly_agree . ' (' . round($row->strongly_agree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->agree . ' (' . round($row->agree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->uncertain . ' (' . round($row->uncertain / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->disagree . ' (' . round($row->disagree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->strongly_disagree . ' (' . round($row->strongly_disagree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->per . '</td>
                                    </tr>';
                    }
                    $i++;
                }
            }

            // Update the last displayed value
            $lastSemesterAndClassCode = $semesterAndClassCode;
        }

        $record .= '</table>';

        PDF::writeHTMLCell(294, 85, 2, 25, $record, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        PDF::AddPage();
        PDF::AddPage();

        $chartReport = DB::select("SELECT category, category_sno, ROUND((SUM(given_answer) / (COUNT(*) * 5)) * 100) AS per
        FROM std_course_evaluation_done
        WHERE type='Radio Button' AND offer_no='$offer_no'
        GROUP BY category, category_sno
        ORDER BY category_sno ASC");

        $chartData = [];

        foreach ($chartReport as $item) {
            $category = $item->category;
            $per = $item->per;

            $chartData[] = [
                'label' => $category,
                'value' => $per,
            ];
        }

        /*$chartData = [
            ['label' => 'Course Content and Organization', 'value' => 92.33],
            ['label' => 'Student Contribution', 'value' => 92.67],
            ['label' => 'Learning Environment and Teaching Methods', 'value' => 92.50],
            ['label' => 'Learning Resources', 'value' => 92.75],
            ['label' => 'Quality of Delivery', 'value' => 91.67],
            ['label' => 'Assessment', 'value' => 89.00],
            ['label' => 'Instructor / Teaching Assistant Evaluation', 'value' => 92.25],
            ['label' => 'Tutorial', 'value' => 93.00],
            ['label' => 'Practical', 'value' => 94.00],
            // Add more data as needed
        ];*/

        // Set the position for the chart
        $chartX = 10;       // X-coordinate of the chart
        $chartY = 30;       // Y-coordinate of the chart
        $chartWidth = 270;  // Width of the chart
        $chartHeight = 80;  // Height of the chart
        $barSpacing = 3;    // Spacing between bars

        // Calculate the total width of the bars including spacing
        $totalBarWidth = $chartWidth - ($barSpacing * (count($chartData) - 1));

        // Calculate the width of each bar with spacing
        $barWidth = $totalBarWidth / count($chartData);

        // Loop through the chart data and draw the bars
        foreach ($chartData as $index => $data) {
            // Calculate the coordinates of the current bar
            $barX = $chartX + ($barWidth + $barSpacing) * $index;
            $barY = $chartY + $chartHeight - $data['value'];

            // Set custom colors for the bar fill and border
            $fillColor = array(0, 102, 0);     // Red fill color (RGB)
            $borderColor = array(25, 51, 0);   // Blue border color (RGB)

            // Draw the bar with custom colors
            PDF::Rect($barX, $barY, $barWidth, $data['value'], 'F', array(), $fillColor, $borderColor);

            // Add the label below the bar
            $labelX = $barX;
            $labelY = $chartY + $chartHeight + 3;
            $labelWidth = $barWidth;
            $labelHeight = 10;
            PDF::MultiCell($labelWidth, $labelHeight, $data['label'], 0, 'C', false, 2, $labelX, $labelY);

            // Add the value label within the bar
            PDF::Text($barX + $barWidth / 2, $barY - 5, $data['value']);
        }

        // DF::AddPage();
        PDF::AddPage();



        $currentY = 25; // Initial Y position

        $parameters = [4, 8, 13, 18, 22]; // List of parameter IDs

        foreach ($parameters as $param) {
            $comments = DB::select("SELECT parameter_id, offer_no, category, given_answer_box
                                    FROM std_course_evaluation_done
                                    WHERE given_answer_box IS NOT NULL
                                    AND offer_no = '$offer_no'
                                    AND parameter_id = $param");

            if (!empty($comments)) {
                $commentList = '<table border="1" cellpadding="3" cellspacing="0">
                                    <tr style="background-color: black; color: white">
                                        <td><strong>Comment About ' . $comments[0]->category . ':</strong></td>
                                    </tr>';

                foreach ($comments as $row) {
                    $commentList .= '<tr><td>' . $row->given_answer_box . '</td></tr>';
                }

                $commentList .= '</table>';

                // Write the comment table at the current Y position
                PDF::writeHTMLCell(294, 0, 2, $currentY, $commentList, 0, 1, 0, true, '', true);

                // Update Y-position for next block dynamically
                $currentY += 100; // Adjust this based on your content size
            }
        }



        //Close & Output PDF Document
        PDF::Output('Course Evaluation Statistics - ' . $offer_type . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }

    public function studentEvaluationTeDownload(Request $request)
    {
        $offer_no = $request->offer_no;
        $reg_std = $request->reg_std;

        $offer_type = $request->offer_type;
        $project = $request->project;
        $faculty = $request->faculty;
        $program = $request->program;

        $query = DB::select("select
        course_id,
        (select project from projects where project_id = a.project_id) as project,
        (select faculty from faculties where faculty_id = a.faculty_id) as faculty,
        (select program_name from programs where program_id = a.program_id) as program,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        (select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
        offer_id,
        a.offer_no,semester_id,
        (select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
        (select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
        (select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
        'CE Download' Download_CE,
        'TE Download' Download_TE
        from all_offerings a
        where  offer_type='$offer_type'
        and    project_id='$project'
        and    faculty_id='$faculty'
        and    offer_no='$offer_no'
        and    offer_id='$program' and '$program' is not null
        order by teacher,course_title");


        $teReport = DB::select("select category,category_sno,emp_id,offer_no,
        (select count(distinct student_id) from student_course_reg_report where offer_no=a.offer_no) as Reg_students,
        course_id,
        (select course_title from courses where course_id=a.course_id) as Course_title,
        parameter_id,
        count(decode(given_answer,5,1,null)) as Strongly_Agree,
        count(decode(given_answer,4,1,null)) as Agree,
        count(decode(given_answer,3,1,null)) as Uncertain,
        count(decode(given_answer,2,1,null)) as Disagree,
        count(decode(given_answer,1,1,null)) as Strongly_Disagree,
        trim(parameter) Parameter,round((sum(given_answer)/(count(*)*5))*100) as per
        from std_teacher_evaluation_done a
        where type='Radio Button'
        and offer_no='$offer_no'
        group by category,category_sno,trim(parameter),parameter_id,emp_id,course_id,offer_no
        order by parameter_id ASC");




        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Teacher Evaluation Statistics - ' . $offer_type);
        PDF::SetSubject('Teacher Evaluation Statistics');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //        $image = url("/public/hr_emp_official_image/avatar.png");
        //
        //        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        //        $imageContent = file_get_contents($img_base64_encoded);
        //        $path = tempnam(sys_get_temp_dir(), 'prefix');
        //
        //        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(265, 2, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(275, 2, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Reg. Stds: ");

        PDF::SetFont('helvetica', 'B', 9);
        //PDF::Text(18, 3, $teReport[0]->reg_students);
        PDF::Text(18, 3, $teReport[0]->reg_students);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 13, $query[0]->project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(16, 18, $query[0]->program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(210, 6, $query[0]->course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(240, 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(230, 16, $query[0]->teacher);

        $logo = 'http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg';
        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = 'http://ums.hamdard.edu.pk//public/assets/images/logo-hu-20.jpg';
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $query[0]->faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Teacher Evaluation Statistics - " . $offer_type);

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(3, 23, 294, 23, $style7);

        $lastSemesterAndClassCode = null;
        $record = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 11px;">
                     <tr>
                        <th width="30" align="center"><strong>PID</strong></th>
                        <th width="630"><strong>Parameter Category</strong></th>
                        <th width="40" align="center"><strong>Turn Out %</strong></th>
                        <th width="55" align="center"><strong>Strongly Agree A</strong></th>
                        <th width="55" align="center"><strong>Agree <br> B</strong></th>
                        <th width="65" align="center"><strong>Uncertain C</strong></th>
                        <th width="60" align="center"><strong>Disagree D</strong></th>
                        <th width="60" align="center"><strong>Strongly Disagree E</strong></th>
                        <th width="40" align="center"><strong>Para PID %age</strong></th>
                    </tr>';

        foreach ($teReport as $programName) {

            $semesterAndClassCode = $programName->category;

            if ($semesterAndClassCode !== $lastSemesterAndClassCode) {

                $record .= '<tr>
                                <td colspan="2" style="font-weight:700; text-align: center"><strong>' . $semesterAndClassCode . '</strong></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>';
                $i = 1;
                foreach ($teReport as $row) {
                    if ($row->category == $semesterAndClassCode) {
                        $record .= '<tr>
                                        <td align="center">' . $i . '</td>
                                        <td>' . $row->parameter . '</td>
                                        <td align="center">100%</td>
                                        <td align="center">' . $row->strongly_agree . ' (' . round($row->strongly_agree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->agree . ' (' . round($row->agree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->uncertain . ' (' . round($row->uncertain / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->disagree . ' (' . round($row->disagree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->strongly_disagree . ' (' . round($row->strongly_disagree / $reg_std * 100) . '%)</td>
                                        <td align="center">' . $row->per . '</td>
                                    </tr>';
                    }
                    $i++;
                }
            }

            // Update the last displayed value
            $lastSemesterAndClassCode = $semesterAndClassCode;
        }

        $record .= '</table>';

        PDF::writeHTMLCell(294, 85, 2, 25, $record, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        PDF::AddPage();

        $chartData = collect($teReport)->map(function ($item) {
            return [
                'label' => $item->parameter_id,
                'value' => $item->per
            ];
        })->toArray();

        // Set the position for the chart
        $chartX = 10;       // X-coordinate of the chart
        $chartY = 30;       // Y-coordinate of the chart
        $chartWidth = 270;  // Width of the chart
        $chartHeight = 80;  // Height of the chart
        $barSpacing = 3;    // Spacing between bars

        // Calculate the total width of the bars including spacing
        $totalBarWidth = $chartWidth - ($barSpacing * (count($chartData) - 1));

        // Calculate the width of each bar with spacing
        $barWidth = $totalBarWidth / count($chartData);

        // Loop through the chart data and draw the bars
        foreach ($chartData as $index => $data) {
            // Calculate the coordinates of the current bar
            $barX = $chartX + ($barWidth + $barSpacing) * $index;
            $barY = $chartY + $chartHeight - $data['value'];

            // Set custom colors for the bar fill and border
            $fillColor = array(0, 102, 0);     // Red fill color (RGB)
            $borderColor = array(25, 51, 0);   // Blue border color (RGB)

            // Draw the bar with custom colors
            PDF::Rect($barX, $barY, $barWidth, $data['value'], 'F', array(), $fillColor, $borderColor);

            // Add the label below the bar
            $labelX = $barX;
            $labelY = $chartY + $chartHeight + 3;
            $labelWidth = $barWidth;
            $labelHeight = 10;
            PDF::MultiCell($labelWidth, $labelHeight, $data['label'], 0, 'C', false, 2, $labelX, $labelY);

            // Add the value label within the bar
            PDF::Text($barX + $barWidth / 2, $barY - 5, $data['value']);
        }

        // ---------------------------------------------------------

        PDF::AddPage();



        $currentY = 25; // Initial Y position

        $parameters = [19,20]; // List of parameter IDs

        foreach ($parameters as $param) {
            $comments = DB::select("select parameter_id,offer_no,category,given_answer_box,length(given_answer_box) for_order1
        from  std_teacher_evaluation_done
        where given_answer_box is not null
        and offer_no='".$offer_no."'
        and parameter_id='".$param."'");

            if (!empty($comments)) {
                $commentList = '<table border="1" cellpadding="3" cellspacing="0">
                                    <tr style="background-color: black; color: white">
                                        <td><strong>Comment About ' . $comments[0]->category . ':</strong></td>
                                    </tr>';

                foreach ($comments as $row) {
                    $commentList .= '<tr><td>' . $row->given_answer_box . '</td></tr>';
                }

                $commentList .= '</table>';

                // Write the comment table at the current Y position
                PDF::writeHTMLCell(294, 0, 2, $currentY, $commentList, 0, 1, 0, true, '', true);

                // Update Y-position for next block dynamically
                $currentY += 100; // Adjust this based on your content size
            }
        }
        //Close and output PDF document
        PDF::Output('Teacher Evaluation Statistics - ' . $offer_type . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }


    public function studentAlumniParameters()
    {
        return view("qec.student_alumni.student_alumni_parameters");
    }


    public function addStudentAlumniParameters()
    {
        return view("qec.student_alumni.add_student_alumni_parameters");
    }

    public function saveStudentAlumniParameters(Request $request)
    {

        $getLastId = DB::table('student_alumni_parameters')->select('*')->orderBy('parameter_id', 'DESC')->first();

        $post['parameter_id'] = $getLastId->parameter_id + 1;
        $post['parameter'] = $request->input('parameter');
        $post['category'] = $request->input('category');
        $post['answer_1'] = 5;
        $post['answer_2'] = 4;
        $post['answer_3'] = 3;
        $post['answer_4'] = 2;
        $post['answer_5'] = 1;

        DB::table('student_alumni_parameters')->insert($post);

        return redirect('/student/alumni/parameters');
    }

    public function editStudentAlumniParameters(Request $request)
    {
        $rowId = base64_decode($request->rowid);

        $getLastId = DB::table('student_alumni_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        return view("qec.student_alumni.edit_student_alumni_parameters")->with(['record' => $getLastId]);
    }

    public function updateStudentAlumniParameters(Request $request)
    {
        $rowId = $request->input('rowId');

        $getRec = DB::table('student_alumni_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        $post['parameter'] = $request->input('parameter');
        $post['category'] = $request->input('category');

        DB::table('student_alumni_parameters')->update($post);

        return redirect('/student/alumni/parameters');
    }

    public function studentAlumniParametersReport(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        return view("qec.student_alumni.student_alumni_parameter_report")->with(['projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function studentAlumniParametersReportAjax(Request $request)
    {
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');
        $program = $request->input('program');
        $emp_id = Auth::user()->emp_id;

        $list = DB::select("select
student_id,
student_name,
father_name,
class_code_id,
STUDENT_CELL_NO,
STUDENT_EMAIL,
STUDENT_NIC,
PERMANENT_ADDRESS,
CURRENT_ADDRESS,
GENDER,
class_code,
(select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) Semester,
(select specialization from specializations where specialization_id=a.specialization_id) Specialization,
(select nvl(project_short_name,project) from projects where project_id=a.project_id) as project,
(select nvl(faculty_short_name,faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
(select nvl(department_short_name,department_name) from departments where department_id=a.department_id) as Dept,
(select nvl(program_short_name,program_name) from programs where program_id=a.program_id) as Program,
'Download' Download
from students_enrollment_report a
where  project_id='$project'
and  faculty_id='$faculty'
and  department_id in (select department_id from table(populate_departments('$emp_id')))
and (department_id='$dept' or '$dept' is null)
and (program_id='$program' or '$program' is null)
and student_id in (select distinct student_id from  student_alumni_General)
order by class_code_id desc");


        $resultList = '<thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Class Code</th>
                                <th>Semester</th>
                                <th>Download</th>
                            </tr>
                            </thead>
                            <tbody>';

        foreach ($list as $row) {
            $resultList .= '<tr>
                            <td>' . $row->student_id . '</td>
                            <td>' . $row->student_name . '</td>
                            <td>' . $row->class_code . '</td>
                            <td>' . $row->semester . '</td>
                            <td>' . $row->download . '</td>
                        </tr>';
        }

        $resultList .= '</tbody>';



        $alumni = DB::select("select
a.student_id,
student_name,
father_name,
class_code_id,
STUDENT_CELL_NO,
STUDENT_EMAIL,
STUDENT_NIC,
PERMANENT_ADDRESS,
CURRENT_ADDRESS,
GENDER,
class_code,
(select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) Semester,
(select specialization from specializations where specialization_id=a.specialization_id) Specialization,
(select nvl(project_short_name,project) from projects where project_id=a.project_id) as project,
(select nvl(faculty_short_name,faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
(select nvl(department_short_name,department_name) from departments where department_id=a.department_id) as Dept,
(select nvl(program_short_name,program_name) from programs where program_id=a.program_id) as Program,
listagg (b.NAME_OF_ORGANIZATION||'('||DESIGNATION||')', ', ') WITHIN GROUP(ORDER BY b.TIME_TO_YEAR) Experiance_Detail
from students_enrollment_report a,student_alumni_experience b
where a.student_id=b.student_id
and  project_id='$project'
and  faculty_id='$faculty'
and  department_id in (select department_id from table(populate_departments('$emp_id')))
and (department_id='$dept' or '$dept' is null)
and (program_id='$program' or '$program' is null)
group by a.student_id,student_name,father_name,class_code_id,STUDENT_CELL_NO,STUDENT_EMAIL,STUDENT_NIC,PERMANENT_ADDRESS,
CURRENT_ADDRESS,GENDER,class_code,class_code_id,specialization_id,project_id,faculty_id,department_id,program_id
order by class_code_id desc");

        $resultAlumni = '<thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Student Name</th>
                                    <th>Class Code</th>
                                    <th>Semester</th>
                                    <th>Experiance Detail</th>
                                </tr>
                                </thead>
                                <tbody>';

        foreach ($alumni as $upc) {
            $resultAlumni .= '<tr>
                                <td>' . $upc->student_id . '</td>
                                <td>' . $upc->student_name . '</td>
                                <td>' . $upc->class_code . '</td>
                                <td>' . $upc->semester . '</td>
                                <td>' . $upc->experiance_detail . '</td>
                            </tr>';
        }

        $resultAlumni .= '</tbody>';

        $array = array(
            'resultList' =>  $resultList,
            'resultAlumni' =>  $resultAlumni
        );

        return $array;
    }

    public function graduatingSurveyParameters()
    {

        $gsp = DB::select("select ROWIDTOCHAR(rowid) id,parameter_id,parameter,
null as edit_link,
category,
answer_1 as A,
answer_2 as B,
answer_3 as C,
answer_4 as D,
answer_5 as E
from graduating_survey_parameters a
order by parameter_id");

        return view("qec.graduating_students.graduating_survey_parameters")->with(['gsp' => $gsp]);
    }


    public function addGraduatingSurveyParameters()
    {
        return view("qec.graduating_students.add_graduating_survey_parameters");
    }

    public function saveGraduatingSurveyParameters(Request $request)
    {

        $getLastId = DB::table('graduating_survey_parameters')->select('*')->orderBy('parameter_id', 'DESC')->first();

        $post['parameter_id'] = $getLastId->parameter_id + 1;
        $post['parameter'] = $request->input('parameter');
        $post['category'] = $request->input('category');
        $post['a'] = 5;
        $post['b'] = 4;
        $post['c'] = 3;
        $post['d'] = 2;
        $post['e'] = 1;

        DB::table('graduating_survey_parameters')->insert($post);

        return redirect('/graduating/survey/parameters');
    }

    public function editGraduatingSurveyParameters(Request $request)
    {
        $rowId = base64_decode($request->rowid);

        $getLastId = DB::table('graduating_survey_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        return view("qec.graduating_students.edit_graduating_survey_parameters")->with(['record' => $getLastId]);
    }

    public function updateGraduatingSurveyParameters(Request $request)
    {
        $rowId = $request->input('rowId');

        $getRec = DB::table('graduating_survey_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        $post['parameter'] = $request->input('parameter');
        $post['category'] = $request->input('category');

        DB::table('graduating_survey_parameters')->update($post);

        return redirect('/graduating/survey/parameters');
    }

    public function graduatingSurveyParametersReport(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        return view("qec.graduating_students.graduating_survey_parameter_report")->with(['projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function graduatingSurveyParametersReportAjax(Request $request)
    {
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');
        $program = $request->input('program');
        $emp_id = Auth::user()->emp_id;

        $list = DB::select("select
ROWIDTOCHAR(rowid) id,
student_id,
roll_no,
student_name,
father_name,
class_code_id,
ADMISSION_NO,
REG_NO,
GR_NO,
ADMISSION_DATE,
ADMISSION_STATUS,
HOUSE_PHONE_NO,
OFFICE_PHONE_NO,
FAX_NO,
STUDENT_CELL_NO,
FATHER_CELL_NO,
STUDENT_EMAIL,
FATHER_EMAIL,
STUDENT_NIC,
FATHER_NIC,
Guardian_name,
Guardian_cell_no,
Guardian_email,
PERMANENT_ADDRESS,
CURRENT_ADDRESS,
dropped_date,
dropped_reason,
DOB,
GENDER,
RELIGION,
class_code,
Section,
status as student_status,

'<img style=\"border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;\" '||
    'src=\"'||
    apex_util.get_blob_file_src('P536_PIC',STUDENT_ID)||
    '\" height=\"50\" width=\"50\" alt=\"Picture\" title=\"Picture\" />'
    PIC,
(select blood_group from blood_groups where blood_group_id=a.blood_group_id) blood_group,
(select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=a.class_code_id)) class,
(select specialization from specializations where specialization_id=a.specialization_id) Specialization,
(select nvl(project_short_name,project) from projects where project_id=a.project_id) as project,
(select nvl(faculty_short_name,faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
(select nvl(department_short_name,department_name) from departments where department_id=a.department_id) as Dept,
(select nvl(program_short_name,program_name) from programs where program_id=a.program_id) as Program,
'Download' Download


from students_enrollment_report a
where  project_id='$project'
        and  faculty_id='$faculty'
        and  department_id in (select department_id from table(populate_departments('$emp_id')))
and (department_id='$dept' or '$dept' is null)
and (program_id='$program' or '$program' is null)
and student_id in (select distinct student_id from graduating_Survey_general_done)
order by class_code_id desc");

        $resultList = '<thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Reg No</th>
                                <th>Class Code</th>
                                <th>Sem / Class</th>
                                <th>Download</th>
                            </tr>
                            </thead>
                            <tbody>';

        foreach ($list as $row) {
            $resultList .= '<tr>
                            <td>' . $row->student_id . '</td>
                            <td>' . $row->student_name . '</td>
                            <td>' . $row->reg_no . '</td>
                            <td>' . $row->class_code . '</td>
                            <td>' . $row->class . '</td>
                            <td><a class="btn btn-sm btn-dark" href="/graduating/survey/parameters/report/download/' . $row->student_id . '" target="_blank">' . $row->download . '</a></td>
                        </tr>';
        }

        $resultList .= '</tbody>';

        $array = array(
            'resultList' =>  $resultList
        );

        return $array;
    }

    public function graduatingSurveyParametersReportDownload(Request $request)
    {

        $sId = $request->sId;

        $query = DB::select("Select a.Student_id,
 (select pic from students_pictures where student_id=a.student_id) as pic,
 Student_name,
 student_nic,
 student_cell_no,
 student_email,
 Father_name,
 (select project from projects where project_id=a.project_id) as Campus,
 (select program_name  from programs where program_id=a.program_id) as Program,
 father_nic,
 father_cell_no,
 father_email,
 gender,
 marital_Status,
 to_Char(DOB,'DD-Mon-YY') as DOB,
 trunc(TRUNC(MONTHS_BETWEEN(SYSDATE, dob))/12) as age,
 (select blood_group from blood_groups where blood_group_id=a.blood_group_id) Blood_group,
 to_char(admission_date,'DD-Mon-YY') as Admission_Date,
 house_phone_no,
 class_code_id,
 class_code,
 permanent_address,
 current_address
 from students_enrollment_report a
 where student_id='$sId'  ");

        $query2 = DB::select(" select * from graduating_Survey_para_done
 where student_id='$sId'");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Graduating Student Survey Form');
        PDF::SetSubject('Graduating Student Survey Form');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('P');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = $query[0]->pic;

        if ($image != null) {
            $stdImage = '@' . $image;
            //$imageSt = 'data:image/png;base64,' . base64_encode($image);
            //$stdImage = "<img src='".$imageSt."'>";
        } else {
            $stdImage = url("/public/hr_emp_official_image/avatar.png");
        }


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Ref#: HU/STD/" . $query[0]->student_id);
        PDF::Text(2, 8, "Date: " . date('d-M-y'));

        $logo = url("/public/assets/images/hu_emp_profile.jpg");
        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   59, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(69, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 12);
        //PDF::line(85,25,125,25);
        PDF::Text(73, 20, "Graduating Student Survey Form");


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 30, "Name: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 30, $query[0]->student_name);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 35, "Born on: ");

        if ($query[0]->dob != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, date('d-M-y', strtotime($query[0]->dob)));
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 40, "CNIC: ");

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(33, 40, $query[0]->student_nic);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 45, "Cell#: ");

        if ($query[0]->student_cell_no != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, $query[0]->student_cell_no);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 50, "Email#: ");

        if ($query[0]->student_email != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, $query[0]->student_email);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, 'N/A');
        }


        //FATHER DETAILS
        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 58, "Father Name: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 58, $query[0]->father_name);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 62, "CNIC: ");

        if ($query[0]->father_nic != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 62, $query[0]->father_nic);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 62, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 66, "Cell#: ");

        if ($query[0]->father_cell_no != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 66, $query[0]->father_cell_no);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 66, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 70, "Email#: ");

        if ($query[0]->father_email != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 70, $query[0]->father_email);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 70, 'N/A');
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 77, "Phone#: ");

        if ($query[0]->house_phone_no != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 77, $query[0]->house_phone_no);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 77, 'N/A');
        }

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 81, "Address: ");

        PDF::SetFont('helvetica', 'R', 11);
        PDF::MultiCell(200, 65, $query[0]->permanent_address, 0, 'L', 0, 1, 33, 81, true, 0, false, true, 0);
        PDF::Ln(4);

        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($stdImage, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        PDF::StartTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 87, 210, 87, $style7);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 90, "Campus");


        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $query[0]->campus, 0, 'L', 0, 1, 5, 97, true);

        PDF::SetFont('helvetica', 'B', 15);
        PDF::MultiCell(55, 85, "Program", 0, 'C', 0, 1, 154, 90, true);



        PDF::SetFont('helvetica', 'R', 10);
        PDF::MultiCell(55, 6, $query[0]->program, 0, 'C', 0, 1, 154, 97, true);
        PDF::Ln(4);

        PDF::SetFont('helvetica', 'B', 12);
        PDF::Text(168, 60, "Student ID");

        PDF::SetFont('helvetica', 'R', 12);
        PDF::Text(168, 65, $query[0]->student_id);


        PDF::SetFont('helvetica', 'B', 15);
        PDF::Text(5, 120, 'Graduating Survey Questionnaire');


        $section = '';

        $section = '<table border="1" cellpadding="3">
                    <tr style="font-size: 10px; background-color: darkgray;">
                     <td width="5%" align="center"><strong>S.No.</strong></td>
                      <td width="60%"><strong>Parameters</strong></td>
                      <td width="10%" align="center"><strong>in (5)</strong></td>
                      </tr>';

        $i = 1;
        foreach ($query2 as $key => $od) {

            $section .= '<tr style="font-size: 10px;">
                                <td align="center">' . $i . '</td>
                                <td>' . $od->parameter . '</td>
                                <td align="center">' . $od->given_answer . '</td>
                            </tr>';
            $i++;
        }

        $section .= '</table>';


        PDF::writeHTMLCell(200, 85, 5, 130, $section, 0, 0, 0, true, '', true);


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-graduating-student-survey-form.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }


    public function facultyCourseReviewReport(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
");

        return view("qec.faculty_evaluation.faculty_course_review_report")->with(['projects' => $projects_list, 'faculties' => $faculty, 'offer_type' => $offer_type]);
    }


    public function facultyCourseReviewReportProgram(Request $request)
    {
        $emp_id = Auth::user()->emp_id;

        $faculty = $request->input('faculty');
        $project = $request->input('project');
        $offer_type = $request->input('offer_type');
        $dept = $request->input('dept');

        $query = DB::select("select
(select program_short_name from programs where program_id=a.program_id) as program,
offer_id
from course_offering A
where offer_type='$offer_type'
and   project_id='$project'
and   program_id in (select program_id from programs where department_id='$dept')
and
(
 (  program_id in (select program_id from programs where faculty_id='$faculty' )
  or (program_id in
      (84,91,142,125,59,98,66,1,6,2,132,123,62,63,141,143,140,160,134,93,130,135,169,128,127,126,113,
       139,133,97,42,43,136,57,181)
       and program_id in (select program_id from programs where faculty_id='$faculty')
        )
 )
)
order by upper(program) ");


        $pro = '<option value="">Choose a Program</option>';
        foreach ($query as $p) {
            $pro .= '<option value="' . $p->offer_id . '">' . $p->program . '</option>';
        }

        return $pro;
    }


    public function facultyCourseReviewReportAjax(Request $request)
    {
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');
        $program = $request->input('program');
        $offer_type = $request->input('offer_type');
        $emp_id = Auth::user()->emp_id;


        $list = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
(select designation from employee_current_designation where emp_id=a.emp_id) Designation,
offer_id,
(select program_short_name from programs where program_id=a.program_id) as Program,
a.offer_no,
case
 when (select count(*) from Faculty_Course_Rev_gen_done where offer_no=a.offer_no)>0 then
     'Download'
 else
      null
end Filled_Status
from all_offerings a
where  offer_type='$offer_type'
and    project_id='$project'
and    faculty_id='$faculty'
and    (department_id='$dept' or '$dept' is null)
and    (offer_id='$program' or '$program' is null)
order by teacher,course_title");


        $resultList = '<thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Designation</th>
                                <th>Course Title</th>
                                <th>Program</th>
                                <th>Offer No</th>
                                <th>Filled Status</th>
                            </tr>
                            </thead>
                            <tbody>';

        foreach ($list as $row) {
            $resultList .= '<tr>
                            <td>' . $row->teacher . '</td>
                            <td>' . $row->designation . '</td>
                            <td>' . $row->course_title . '</td>
                            <td>' . $row->program . '</td>
                            <td>' . $row->offer_no . '</td>
                            <td>';
            if ($row->filled_status != null) {
                $resultList .= '<a class="btn btn-sm btn-dark" href="/faculty/course/review/report/download/' . $project . '/' . $row->offer_no . '/' . $row->offer_id . '" target="_blank">' . $row->filled_status . '</a></td>';
            }

            $resultList .= '</tr>';
        }

        $resultList .= '</tbody>';

        $array = array(
            'resultList' =>  $resultList
        );

        return $array;
    }


    public function facultyCourseReviewReportDownload(Request $request)
    {

        $offer_no = $request->offer_no;
        $offer_id = $request->offer_id;
        $project_id = $request->project;

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $query = DB::select("select emp_id,course_id,offer_no,offer_id,
 (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher_name,
 (select pic from employees_pictures where emp_id=a.emp_id) as pic,
 (select official_email from employees where emp_id=a.emp_id) email,
 (select designation from employee_current_designation where emp_id=a.emp_id) as Designation,
 (select course_title from courses where course_id=a.course_id) || ' (Offer No: ' || offer_no || ')' as Course_title,
 (select course_code from courses where course_id=a.course_id) as Course_code,
 (select credit_hrs from courses where course_id=a.course_id) as Credit_hrs,
 (select offer_type from course_offering where offer_id = (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
 (select program_name from programs  where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
 CURRICULUM,
 ASSESSMENT ,
 ENHANCEMENT,
 OUTLINE
 from Faculty_Course_Rev_gen_done a
 where offer_id='$offer_id'
 and (offer_no='$offer_no' or nvl('$offer_no',0)=0)");


        $grades = DB::select("select offer_no,Grade,count(*) total
 from sessional_exam_grade
 where offer_no = '$offer_no'
 group by grade,offer_no
 order by grade asc");


        $assessment = DB::select("select offer_no,Exam, total_marks
 from sessional_exams_no_of_exams
  where offer_no = '$offer_no'");


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Faculty Course Review Form');
        PDF::SetSubject('Faculty Course Review Form');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('P');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = $query[0]->pic;

        if ($image != null) {
            $stdImage = '@' . $image;
            //$imageSt = 'data:image/png;base64,' . base64_encode($image);
            //$stdImage = "<img src='".$imageSt."'>";
        } else {
            $stdImage = url("/public/hr_emp_official_image/avatar.png");
        }


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        //$logo = url("/public/assets/images/hu_emp_profile.jpg");
        $logo = "http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg";
        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        //$img_file = url("/public/assets/images/logo-hu-20.jpg");
        $img_file = "http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg";
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   39, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(69, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(78, 18, "Faculty Course Review Form");


        PDF::SetFont('helvetica', '', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(93, 22, $project->project);


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 30, "Name: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 30, $query[0]->teacher_name);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 35, "Designation: ");

        if ($query[0]->designation != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, $query[0]->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 40, "Email: ");

        if ($query[0]->email != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, $query[0]->email);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, 'N/A');
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 45, "Semester: ");

        if ($query[0]->offer_type != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, $query[0]->offer_type);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 50, "Course Code: ");

        if ($query[0]->course_code != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, $query[0]->course_code);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, 'N/A');
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 55, "Program: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 55, $query[0]->program);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 60, "Course Title: ");

        if ($query[0]->course_title != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 60, $query[0]->course_title);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 60, "N/A");
        }


        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($stdImage, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        PDF::StartTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 67, 210, 67, $style7);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 70, 'Distribution of Grade/Marks and other Outcomes');


        $section = '';

        $section = '<table border="1" cellpadding="3" width="290" style="font-size: 10px; text-align: center">
                    <tr style=" background-color: darkgray;">
                     <td align="center"><strong>Grade</strong></td>
                      <td align="center"><strong>Total</strong></td>
                      </tr>';

        $total = 0;
        foreach ($grades as $row) {
            $section .= '<tr>
                            <td>' . $row->grade . '</td>
                            <td>' . $row->total . '</td>
                         </tr>';

            $total += $row->total;
        }


        $section .= '<tr style=" background-color: darkgray;">
                        <td align="right">Total</td>
                        <td>' . $total . '</td>
                     </tr>
                     </table>';


        PDF::writeHTMLCell(200, 85, 5, 75, $section, 0, 0, 0, true, '', true);



        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(95, 70, 'Assessment Methods: ( exams, weightings etc)');


        $section2 = '';

        $section2 = '<table border="1" cellpadding="3" width="390" style="font-size: 10px;">
                    <tr style=" background-color: darkgray;">
                     <td><strong>Exam</strong></td>
                      <td align="center"><strong>Total Marks</strong></td>
                      </tr>';
        $total_marks = 0;
        foreach ($assessment as $r) {
            $section2 .= '<tr>
                            <td>' . $r->exam . '</td>
                            <td align="center">' . $r->total_marks . '</td>
                         </tr>';

            $total_marks += $r->total_marks;
        }

        $section2 .= '<tr style=" background-color: darkgray;">
                        <td align="right">Total</td>
                        <td align="center">' . $total_marks . '</td>
                     </tr>
                     </table>';

        PDF::writeHTMLCell(200, 85, 95, 75, $section2, 0, 0, 0, true, '', true);



        $section3 = '<table border="1" cellpadding="5" style="font-size: 11px;">
                        <tr style=" background-color: #ccc;">
                            <td>Curriculum: comment on the continuing appropriateness of the Course curriculum in relation to the intended learning outcomes (course objectives)
and its compliance with the HEC Approved / Revised National Curriculum Guidelines</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->curriculum . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Assessment: comment on the continuing effectiveness of method(s) of assessment in relation to the intended learning outcomes (Course objectives)</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->assessment . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Enhancement: comment on the implementation of changes proposed in earlier Faculty Course Review Reports</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->enhancement . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Outline any changes in the future delivery or structure of the Course that this semester/term\'s experience may prompt</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->outline . '</td>
                        </tr>
                     </table>';


        PDF::writeHTMLCell(200, 85, 5, 150, $section3, 0, 0, 0, true, '', true);


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-Faculty-Course-Review-Form.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }


    public function facultySurveyParameters()
    {
        return view("qec.faculty_evaluation.faculty_survey_parameters");
    }


    public function addFacultySurveyParameters()
    {
        return view("qec.faculty_evaluation.add_faculty_evaluation_parameters");
    }

    public function saveFacultySurveyParameters(Request $request)
    {

        $getLastId = DB::table('Faculty_Survey_parameters')->select('*')->orderBy('parameter_id', 'DESC')->first();

        $post['parameter_id'] = $getLastId->parameter_id + 1;
        $post['parameter_sno'] = $getLastId->parameter_id + 1;
        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');
        $post['a'] = 5;
        $post['b'] = 4;
        $post['c'] = 3;
        $post['d'] = 2;
        $post['e'] = 1;

        DB::table('Faculty_Survey_parameters')->insert($post);

        return redirect('/faculty/survey/parameters');
    }

    public function editFacultySurveyParameters(Request $request)
    {
        $rowId = base64_decode($request->rowid);

        $getLastId = DB::table('Faculty_Survey_parameters')
            ->select('*')->where('rowid', $rowId)->first();

        return view("qec.faculty_evaluation.edit_faculty_evaluation_parameters")->with(['record' => $getLastId]);
    }

    public function updateFacultySurveyParameters(Request $request)
    {
        $rowId = $request->input('rowId');

        $getRec = DB::table('Faculty_Survey_parameters')
            ->select('*') > where('rowid', $rowId)->first();

        $post['parameter'] = $request->input('parameter');
        $post['type'] = $request->input('type');
        $post['category'] = $request->input('category');
        $post['category_sno'] = $request->input('category_sno');

        DB::table('Faculty_Survey_parameters')->update($post);

        return redirect('/faculty/survey/parameters');
    }

    public function facultySurveyReport(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
--union all
--select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
--union all
--select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
--union all
--select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
");

        return view("qec.faculty_evaluation.faculty_survey_report")->with(['projects' => $projects_list, 'faculties' => $faculty, 'offer_type' => $offer_type]);
    }

    public function facultySurveyReportAjax(Request $request)
    {
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $dept = $request->input('dept');
        $program = $request->input('program');
        $offer_type = $request->input('offer_type');
        $emp_id = Auth::user()->emp_id;


        $list = DB::select("select
emp_id,
(select designation from employee_current_Designation where emp_id=a.emp_id) Designation,
Teacher,
substr(a.offer_type,-4) as year,
case
 when (select count(*) from Faculty_Survey_para_done where year=substr(a.offer_type,-4) and emp_id=a.emp_id)>0 then
     'Download'
 else
      null
end Filled_Status
from all_offerings a
where  offer_type='$offer_type'
and    project_id='$project'
and    faculty_id='$faculty'
and    (department_id='$dept' or '$dept' is null)
and    (offer_id='$program' or '$program' is null)
group by emp_id,teacher,offer_type
order by teacher");

        $resultList = '<thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Designation</th>
                                <th>Year</th>
                                <th>Filled Status</th>
                            </tr>
                            </thead>
                            <tbody>';

        foreach ($list as $row) {
            $resultList .= '<tr>
                            <td>' . $row->teacher . '</td>
                            <td>' . $row->designation . '</td>
                            <td>' . $row->year . '</td>
                            <td>';
            if ($row->filled_status != null) {
                $resultList .= '<a class="btn btn-sm btn-dark" href="/faculty/survey/report/download/' . $project . '/' . $row->year . '/' . $row->emp_id . '" target="_blank">' . $row->filled_status . '</a></td>';
            }

            $resultList .= '</tr>';
        }

        $resultList .= '</tbody>';

        $array = array(
            'resultList' =>  $resultList
        );

        return $array;
    }

    public function facultySurveyReportDownload(Request $request)
    {

        $year = $request->year;
        $emp_id = $request->emp_id;
        $project_id = $request->project;


        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();

        $query = DB::select("Select a.emp_id,
 (select pic from employees_pictures where emp_id=a.emp_id) as pic,
 Emp_name,
 official_email as email,
 gender,
 (select designation from employee_current_designation where emp_id=a.emp_id) as Designation
 from employees a
 where emp_id in (select distinct emp_id from faculty_survey_para_done where emp_id='$emp_id' and year='$year')");


        $reviewParameter = DB::select("select * from faculty_survey_para_done
 where emp_id='$emp_id'
 and year='$year'
 and type='Radio Button'
 order by category_Sno,parameter_sno");


        $reviewInput = DB::select("select * from faculty_survey_para_done
 where emp_id='$emp_id'
 and year='$year'
 and type<>'Radio Button'
 order by category_Sno,parameter_sno");


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Faculty Survey Form For Year Ended ' . $year);
        PDF::SetSubject('Faculty Survey Form For Year Ended ' . $year);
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('P');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = $query[0]->pic;

        if ($image != null) {
            $stdImage = '@' . $image;
            //$imageSt = 'data:image/png;base64,' . base64_encode($image);
            //$stdImage = "<img src='".$imageSt."'>";
        } else {
            $stdImage = url("/public/hr_emp_official_image/avatar.png");
        }


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = "http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg";
        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file='http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg';
        // //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   39, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 19);
        PDF::Text(69, 11, "In Pursuit of Excellence");


        PDF::SetFont('helvetica', '', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(68, 18, 'Faculty Survey Form For Year Ended ' . $year);


        PDF::SetFont('helvetica', '', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(93, 22, $project->project);


        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 30, "Emp ID: ");

        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(33, 30, $query[0]->emp_id);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 35, "Name: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 35, $query[0]->emp_name);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 40, "Designation: ");

        if ($query[0]->designation != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, $query[0]->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 45, "Email: ");

        if ($query[0]->email != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, $query[0]->email);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, 'N/A');
        }


        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($stdImage, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        PDF::StartTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 67, 210, 67, $style7);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(75, 70, 'Faculty Course Review Parameters');


        $section = '';

        $section = '<table border="1" cellpadding="3" style="font-size: 10px;">
                    <tr style=" background-color: darkgray;">
                     <td align="center" width="30"><strong>Sno</strong></td>
                      <td width="600"><strong>Parameters</strong></td>
                      <td align="center" width="80"><strong>Answer</strong></td>
                      </tr>';

        $t = 1;
        foreach ($reviewParameter as $row) {
            $section .= '<tr>
                            <td>' . $t . '</td>
                            <td>' . $row->parameter . '</td>';

            if ($row->given_answer == 3) {
                $section .= '<td>Uncertain</td>';
            } elseif ($row->given_answer == 4) {
                $section .= '<td>Satisfied</td>';
            } elseif ($row->given_answer == 5) {
                $section .= '<td>Very Satisfied</td>';
            }



            $section .= '</tr>';
            $t++;
        }


        $section .= '</table>';


        PDF::writeHTMLCell(200, 85, 5, 80, $section, 0, 0, 0, true, '', true);



        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(75, 180, 'Faculty Course Review Input Boxes');


        $section2 = '';

        $section2 = '<table border="1" cellpadding="3" style="font-size: 10px;">
                    <tr style=" background-color: darkgray;">
                     <td align="center" width="30"><strong>Sno</strong></td>
                      <td width="620"><strong>Parameters</strong></td>
                      <td align="center" width="50"><strong>Answer</strong></td>
                      </tr>';
        $m = 1;
        foreach ($reviewInput as $r) {
            $section2 .= '<tr>
                            <td>' . $m . '</td>
                            <td>' . $r->parameter . '</td>
                            <td>' . $r->given_answer_box . '</td>
                         </tr>';

            $m++;
        }

        $section2 .= '</table>';

        PDF::writeHTMLCell(200, 85, 5, 190, $section2, 0, 0, 0, true, '', true);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-Faculty-Survey-Form-For-Year-Ended-' . $year . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }






    public function faculty_course_review()
    {

        return view("qec.faculty_course_review.faculty_course_review");
    }


    public function faculty_course_review_form($offer_id, $offer_no, $course_id, $course_title)
    {
        $offer_id = decrypt($offer_id);
        $offer_no = decrypt($offer_no);
        $course_id = decrypt($course_id);
        $course_title = decrypt($course_title);
        // dd($offer_id,$offer_no,$course_id,$course_title);
        return view("qec.faculty_course_review.faculty_course_review_form", compact('offer_id', 'offer_no', 'course_id', 'course_title'));
    }

    public function faculty_course_review_store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $offer_id = decrypt($request->offer_id);
        $offer_no = decrypt($request->offer_no);
        $course_id = decrypt($request->course_id);
        $course_title = decrypt($request->course_title);
        // dd($offer_id,$offer_no,$course_id);
        $data_exist = DB::table('faculty_course_rev_gen_done')->where(['course_id' => $course_id, 'offer_id' => $offer_id, 'offer_no' => $offer_no, 'emp_id' => $userprofile->emp_id])->first();
        if ($data_exist == null) {
            DB::table('faculty_course_rev_gen_done')->insert([
                'emp_id' => $userprofile->emp_id,
                'course_id' => $course_id,
                'offer_id' => $offer_id,
                'offer_no' => $offer_no,
                'entry_date' => date('Y-m-d')
            ]);
        }

        return redirect('/faculty/course/review/view/' . encrypt($offer_id) . '/' . encrypt($offer_no) . '/' . encrypt($course_id) . '/' . encrypt($course_title) . '');
    }

    public function faculty_course_review_view($offer_id, $offer_no, $course_id, $course_title)
    {
        $userprofile = session()->get('userinfo');
        $offer_id = decrypt($offer_id);
        $offer_no = decrypt($offer_no);
        $course_id = decrypt($course_id);
        $course_title = decrypt($course_title);
        // dd($offer_id,$offer_no,$course_id,$course_title);
        $data = DB::table('faculty_course_rev_gen_done')->where(['course_id' => $course_id, 'offer_id' => $offer_id, 'offer_no' => $offer_no, 'emp_id' => $userprofile->emp_id])->first();
        // dd($data);
        return view("qec.faculty_course_review.faculty_course_review_view", compact('data', 'offer_id', 'offer_no', 'course_id', 'course_title'));
    }

    public function faculty_course_review_update(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $offer_id = decrypt($request->offer_id);
        $offer_no = decrypt($request->offer_no);
        $course_id = decrypt($request->course_id);
        $course_title = decrypt($request->course_title);
        $data = DB::table('faculty_course_rev_gen_done')->where(['course_id' => $course_id, 'offer_id' => $offer_id, 'offer_no' => $offer_no, 'emp_id' => $userprofile->emp_id])->update([
            'curriculum' => $request->curriculum,
            'assessment' => $request->assessment,
            'enhancement' => $request->enhancement,
            'outline' => $request->outline
        ]);

        // dd($data);
        return redirect('/faculty/course/review')->with('success', 'Record Updated Successfully');
    }



    public function faculty_course_review_print(Request $request)
    {

        $offer_no = decrypt($request->offer_no);
        $offer_id = decrypt($request->offer_id);
        $project_id = decrypt($request->project);
        $faculty_id = decrypt($request->faculty);

        $project = DB::table('projects')->select('*')->where('project_id', $project_id)->first();
        $faculty = DB::table('faculties')->select('*')->where('faculty_id', $faculty_id)->first();

        $query = DB::select("select emp_id,course_id,offer_no,offer_id,
 (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher_name,
 (select pic from employees_pictures where emp_id=a.emp_id) as pic,
 (select official_email from employees where emp_id=a.emp_id) email,
 (select designation from employee_current_designation where emp_id=a.emp_id) as Designation,
 (select course_title from courses where course_id=a.course_id) || ' (Offer No: ' || offer_no || ')' as Course_title,
 (select course_code from courses where course_id=a.course_id) as Course_code,
 (select credit_hrs from courses where course_id=a.course_id) as Credit_hrs,
 (select offer_type from course_offering where offer_id = (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
 (select program_name from programs  where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
 CURRICULUM,
 ASSESSMENT ,
 ENHANCEMENT,
 OUTLINE
 from Faculty_Course_Rev_gen_done a
 where offer_id='$offer_id'
 and (offer_no='$offer_no' or nvl('$offer_no',0)=0)");


        $grades = DB::select("select offer_no,Grade,count(*) total
 from sessional_exam_grade
 where offer_no = '$offer_no'
 group by grade,offer_no
 order by grade asc");


        $assessment = DB::select("select offer_no,Exam, total_marks
 from sessional_exams_no_of_exams
  where offer_no = '$offer_no'");


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Faculty Course Review Form');
        PDF::SetSubject('Faculty Course Review Form');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('P');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = $query[0]->pic;

        if ($image != null) {
            $stdImage = '@' . $image;
            //$imageSt = 'data:image/png;base64,' . base64_encode($image);
            //$stdImage = "<img src='".$imageSt."'>";
        } else {
            $stdImage = url("/public/hr_emp_official_image/avatar.png");
        }


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: " . date('d-M-y'));

        $logo = url("http://ums.hamdard.edu.pk/public/assets/images/hu_emp_profile.jpg");
        PDF::Image($logo, 45, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = url("http://ums.hamdard.edu.pk/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        PDF::Rect(0, 28, PDF::getPageWidth(),   39, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(58, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(58, 11, $project->project);

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 11);
        PDF::Text(58, 15, $faculty->faculty);


        PDF::SetFont('helvetica', 'B', 11);
        //PDF::line(85,25,125,25);
        PDF::Text(70, 22, "Faculty Course Review Form");

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 28, 210, 28, $style7);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 30, "Name: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 30, $query[0]->teacher_name);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 35, "Designation: ");

        if ($query[0]->designation != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, $query[0]->designation);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 35, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 40, "Email: ");

        if ($query[0]->email != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, $query[0]->email);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 40, 'N/A');
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 45, "Semester: ");

        if ($query[0]->offer_type != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, $query[0]->offer_type);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 45, "N/A");
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 50, "Course Code: ");

        if ($query[0]->course_code != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, $query[0]->course_code);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 50, 'N/A');
        }


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 55, "Program: ");

        PDF::SetFont('helvetica', 'B', 11);
        PDF::Text(33, 55, $query[0]->program);


        PDF::SetFont('helvetica', 'R', 11);
        PDF::Text(5, 60, "Course Title: ");

        if ($query[0]->course_title != '') {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 60, $query[0]->course_title);
        } else {
            PDF::SetFont('helvetica', 'R', 11);
            PDF::Text(33, 60, "N/A");
        }


        PDF::StartTransform();
        // set clipping mask
        PDF::StarPolygon(180, 37, 22, 90, 3, 0, 1, 'CNZ');
        PDF::Image($stdImage, 158, 15, 44, 44, 'JPG', '', '', true, 72);
        PDF::StopTransform();


        PDF::StartTransform();

        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229, 229, 229));
        PDF::line(0, 67, 210, 67, $style7);


        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(5, 70, 'Distribution of Grade/Marks and other Outcomes');


        $section = '';

        $section = '<table border="1" cellpadding="3" width="290" style="font-size: 10px; text-align: center">
                    <tr style=" background-color: darkgray;">
                     <td align="center"><strong>Grade</strong></td>
                      <td align="center"><strong>Total</strong></td>
                      </tr>';

        $total = 0;
        foreach ($grades as $row) {
            $section .= '<tr>
                            <td>' . $row->grade . '</td>
                            <td>' . $row->total . '</td>
                         </tr>';

            $total += $row->total;
        }


        $section .= '<tr style=" background-color: darkgray;">
                        <td align="right">Total</td>
                        <td>' . $total . '</td>
                     </tr>
                     </table>';


        PDF::writeHTMLCell(200, 85, 5, 75, $section, 0, 0, 0, true, '', true);



        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(95, 70, 'Assessment Methods: ( exams, weightings etc)');


        $section2 = '';

        $section2 = '<table border="1" cellpadding="3" width="390" style="font-size: 10px;">
                    <tr style=" background-color: darkgray;">
                     <td><strong>Exam</strong></td>
                      <td align="center"><strong>Total Marks</strong></td>
                      </tr>';
        $total_marks = 0;
        foreach ($assessment as $r) {
            $section2 .= '<tr>
                            <td>' . $r->exam . '</td>
                            <td align="center">' . $r->total_marks . '</td>
                         </tr>';

            $total_marks += $r->total_marks;
        }

        $section2 .= '<tr style=" background-color: darkgray;">
                        <td align="right">Total</td>
                        <td align="center">' . $total_marks . '</td>
                     </tr>
                     </table>';

        PDF::writeHTMLCell(200, 85, 95, 75, $section2, 0, 0, 0, true, '', true);



        $section3 = '<table border="1" cellpadding="5" style="font-size: 11px;">
                        <tr style=" background-color: #ccc;">
                            <td>Curriculum: comment on the continuing appropriateness of the Course curriculum in relation to the intended learning outcomes (course objectives)
and its compliance with the HEC Approved / Revised National Curriculum Guidelines</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->curriculum . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Assessment: comment on the continuing effectiveness of method(s) of assessment in relation to the intended learning outcomes (Course objectives)</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->assessment . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Enhancement: comment on the implementation of changes proposed in earlier Faculty Course Review Reports</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->enhancement . '</td>
                        </tr>
                        <tr style=" background-color: #ccc;">
                            <td>Outline any changes in the future delivery or structure of the Course that this semester/term\'s experience may prompt</td>
                        </tr>
                        <tr>
                            <td>' . $query[0]->outline . '</td>
                        </tr>
                     </table>';


        PDF::writeHTMLCell(200, 85, 5, 150, $section3, 0, 0, 0, true, '', true);


        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('HU-Faculty-Course-Review-Form.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+

    }


    public function cumulativeTeacherEvaluationParameters()
    {


        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        return view("qec.cumulative_teacher_evaluation_report")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }

    public function cumulativeTeacherEvaluationParametersPost(Request $request)
    {

        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $program = $request->input('program');
        //dd($program);
        if($program !== null){

            $query = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
(select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
offer_id,
a.offer_no,semester_id,
(select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
(select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
(select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
'CE Download' Download_CE,
'TE Download' Download_TE
from all_offerings a
where  offer_type='$offer_type'
and    project_id='$project'
and    faculty_id='$faculty'
and    offer_id='$program' and '$program' is not null
and emp_id is not null
order by teacher,course_title");

        }else{


            $query = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
(select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
offer_id,
a.offer_no,semester_id,
(select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
(select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
(select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
'CE Download' Download_CE,
'TE Download' Download_TE
from all_offerings a
where  offer_type='$offer_type'
and    project_id='$project'
and    faculty_id='$faculty'
and emp_id is not null
order by teacher,course_title");

        }







        //dd($query);

        $offer_no = $query[0]->offer_no;

        $teReport = [];

        foreach ($query as $val) {

            //dd($val->offer_no);


            /*$teReport [$val->offer_no]= DB::select("select offer_no,
 parameter_id,
 trim(parameter) Parameter,round((sum(given_answer)/(count(*)*5))*100) as per
 from std_teacher_evaluation_done a
 where type='Radio Button'
 and offer_no='".$val->offer_no."'
 group by trim(parameter),parameter_id,offer_no
 order by parameter_id ASC");*/

            $check = DB::select("select offer_no,
           parameter_id,
           trim(parameter) as Parameter,
           round((sum(given_answer)/(count(*)*5))*100) as per
    from std_teacher_evaluation_done a
    where type = 'Radio Button'
      and offer_no = '" . $val->offer_no . "'
      and exists (
          select *
          from std_teacher_evaluation_done b
          where b.offer_no = '" . $val->offer_no . "'
      )
    group by trim(parameter), parameter_id, offer_no
    order by parameter_id ASC");


            if (count($check) > 0) {
                $teReport[$val->offer_no] = DB::select("select offer_no,
 parameter_id,
 trim(parameter) Parameter,round((sum(given_answer)/(count(*)*5))*100) as per
 from std_teacher_evaluation_done a
 where type='Radio Button'
 and offer_no='" . $val->offer_no . "'
 group by trim(parameter),parameter_id,offer_no
 order by parameter_id ASC");
            }
        }

        //dd($teReport);

        $resultCurrent = null;
        $resultCurrentTd = [];
        $employee = [];
        $lastTeacher = ''; // To track the last teacher
        $teacherSum = 0;   // To accumulate the sum of averages for each teacher
        $teacherCount = 0; // To count the number of courses for each teacher


        foreach ($query as $row) {
            // Check if the current teacher is different from the last teacher
            if ($row->teacher !== $lastTeacher && $lastTeacher !== '') {
                // Calculate the sum of averages for the last teacher
                $teacherAverageSum = $teacherSum / $teacherCount;

                // Add a blank row with the teacher's average sum
                $resultCurrent .= '<tr>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td style="text-align: right; font-weight: 700">Sum of Averages for ' . $lastTeacher . ':</td colspan="3">';
                $resultCurrent .= '<td style="font-weight: 700"><strong>' . number_format((float)$teacherAverageSum, 2, '.', '') . '</strong></td></tr>';

                // Reset the sum and count for the new teacher
                $teacherSum = 0;
                $teacherCount = 0;
            }

            $lastTeacher = $row->teacher; // Update the last teacher name





            $employee[$row->emp_id][] = $row->emp_id;

            $resultCurrent .= '<tr>';

            $totVal = 0;
            foreach ($teReport as $key => $val) {

                foreach ($val as $k => $innerVal) {

                    // Append each <td> element to the array
                    if ($key == $row->offer_no) {
                        if ($k == 0) {
                            $resultCurrent .= '<td>' . $row->teacher . '</td><td>' . $row->course_title . '</td>                        <td>' . $row->offer_no . '</td>                        <td>' . $row->total_stds . '</td>';
                        }

                        $totVal += $innerVal->per;
                        $resultCurrentTd[$row->offer_no][] = '<td>' . $innerVal->per . '</td>';
                    }
                }
            }

            $rows = '18';
            $avg = $totVal / $rows;

            // Add to the teacher's sum of averages and increment the count
            $teacherSum += $avg;
            $teacherCount++;

            // Convert the array of <td> elements into a string and concatenate
            if (isset($resultCurrentTd[$row->offer_no])) {
                $resultCurrent .= implode('', $resultCurrentTd[$row->offer_no]);
            }
            if (number_format((float)$avg, 2, '.', '') != '0.00') {
                $resultCurrent .= '<td><strong>' . number_format((float)$avg, 2, '.', '') . '</strong></td>';
            }

            $resultCurrent .= ' </tr>';
            //
            //                        if(count($employee)){
            //
            //                        $resultCurrent .= ' <tr>
            //                        <td colspan="23"></td>
            //
            //                        </tr>';
            //                        }
        }

        $cleanedHtml = preg_replace('/<tr>\s*(<td>\s*<\/td>\s*)*<\/tr>/', '', $resultCurrent);

        $array = array(
            'resultCurrent' =>  $cleanedHtml
        );

        return $array;
    }




    public function cumulativeStudentEvaluationParameters()
    {


        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-5)) type2 from dual");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        return view("qec.cumulative_student_evaluation_report")->with(['offer_type' => $offer_type, 'projects' => $projects_list, 'faculties' => $faculty]);
    }



    public function cumulativeStudentEvaluationParametersPost(Request $request)
    {
        $offer_type = $request->input('offer_type');
        $project = $request->input('project');
        $faculty = $request->input('faculty');
        $program = $request->input('program');


if($program !== null){
    $query = DB::select("select
        course_id,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        (select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
        offer_id,
        a.offer_no,
        semester_id,
        (select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
        (select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
        (select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
        'CE Download' Download_CE,
        'TE Download' Download_TE
        from all_offerings a
        where offer_type='$offer_type'
        and project_id='$project'
        and faculty_id='$faculty'
        and offer_id='$program' and '$program' is not null
        order by teacher, course_title");

}else{

    $query = DB::select("select
        course_id,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        (select category from EMPLOYEES where EMP_ID = a.emp_id) as Category,
        offer_id,
        a.offer_no,
        semester_id,
        (select count(student_id) from student_Course_registeration where offer_no=a.offer_no) as Total_Stds,
        (select count(distinct student_id) from std_course_evaluation_done where offer_no=a.offer_no) Course_Evaluated_Stds,
        (select count(distinct student_id) from std_teacher_evaluation_done where offer_no=a.offer_no) Teacher_Evaluated_Stds,
        'CE Download' Download_CE,
        'TE Download' Download_TE
        from all_offerings a
        where offer_type='$offer_type'
        and project_id='$project'
        and faculty_id='$faculty'
        order by teacher, course_title");
}


        //dd($query);
        $teReport = [];

        foreach ($query as $val) {
            $check = DB::select("select offer_no,emp_id,
            parameter_id,
            trim(parameter) as Parameter,
            round((sum(given_answer)/(count(*)*5))*100) as per
            from std_course_evaluation_done a
            where type = 'Radio Button'
            and offer_no = '" . $val->offer_no . "'
            and exists (
                select *
                from std_course_evaluation_done b
                where b.offer_no = '" . $val->offer_no . "'
            )
            group by trim(parameter), parameter_id, offer_no,emp_id
            order by parameter_id ASC");

            if (count($check) > 0) {
                $teReport[$val->offer_no] = DB::select("select offer_no,emp_id,
                parameter_id,
                trim(parameter) Parameter,
                round((sum(given_answer)/(count(*)*5))*100) as per
                from std_course_evaluation_done a
                where type='Radio Button'
                and offer_no='" . $val->offer_no . "'
                group by trim(parameter), parameter_id, offer_no, emp_id
                order by parameter_id ASC");
            }
        }

        $resultCurrent = '';
        $lastTeacher = ''; // To track the last teacher
        $teacherSum = 0;   // To accumulate the sum of averages for each teacher
        $teacherCount = 0; // To count the number of courses for each teacher

        foreach ($query as $row) {
            // Check if the current teacher is different from the last teacher
            if ($row->teacher !== $lastTeacher && $lastTeacher !== '') {
                // Calculate the sum of averages for the last teacher
                $teacherAverageSum = $teacherSum / $teacherCount;

                // Add a blank row with the teacher's average sum
                $resultCurrent .= '<tr>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td ></td>
<td style="text-align: right; font-weight: 700">Sum of Averages for ' . $lastTeacher . ':</td colspan="3">';
                $resultCurrent .= '<td style="font-weight: 700"><strong>' . number_format((float)$teacherAverageSum, 2, '.', '') . '</strong></td></tr>';

                // Reset the sum and count for the new teacher
                $teacherSum = 0;
                $teacherCount = 0;
            }

            $lastTeacher = $row->teacher; // Update the last teacher name

            $resultCurrent .= '<tr>';
            $totVal = 0;
            $currentRowTds = 0; // Initialize counter for <td> elements in the current <tr>

            foreach ($teReport as $key => $val) {
                foreach ($val as $k => $innerVal) {
                    if ($key == $row->offer_no) {
                        if ($k == 0) {
                            $resultCurrent .= '<td >' . $row->teacher . '</td>
                                      <td >' . $row->course_title . '</td>
                                      <td >' . $row->offer_no . '</td>
                                      <td >' . $row->total_stds . '</td>';
                            $currentRowTds += 4; // Increment the <td> count for these 4 <td>
                        }

                        $totVal += $innerVal->per;
                        $resultCurrent .= '<td >' . $innerVal->per . '</td>';
                        $currentRowTds++; // Increment for each added <td>
                    }
                }
            }

            $rows = '29'; // The number of rows you are calculating
            $avg = $totVal / $rows;

            // Add to the teacher's sum of averages and increment the count
            $teacherSum += $avg;
            $teacherCount++;

            // Add average column if it's not zero
            if (number_format((float)$avg, 2, '.', '') != '0.00') {
                $currentRowTds++; // Count this <td>
            }

            // Check if the current row has fewer than 34 <td>, and add blank <td> elements if needed
            if ($currentRowTds < 34) {
                $tdsToAdd = 34 - $currentRowTds;
                for ($i = 0; $i < $tdsToAdd; $i++) {
                    $resultCurrent .= '<td></td>'; // Add empty <td> elements
                }
            }

            // Add average column if it's not zero
            if (number_format((float)$avg, 2, '.', '') != '0.00') {
                $resultCurrent .= '<td ><strong>' . number_format((float)$avg, 2, '.', '') . '</strong></td>';
            }

            $resultCurrent .= '</tr>'; // End the current row
        }

        // Handle the last teacher's sum after exiting the loop
        /*if ($teacherCount > 0) {
            $teacherAverageSum = $teacherSum / $teacherCount;
            $resultCurrent .= '<tr><td colspan="33" style="text-align: right;">Sum of Averages for ' . $lastTeacher . ':</td>';
            $resultCurrent .= '<td><strong>' . number_format((float)$teacherAverageSum, 2, '.', '') . '</strong></td></tr>';
        }*/



        $array = array(
            'resultCurrent' => $resultCurrent
        );

        return $array;
    }



    public function oldCMSEvaluationReport(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        //    $departments = DB::select("select department_id, department_name
        //												from departments
        //												where department_id in (select department_id from  table(populate_departments('$emp_id')))
        //												order by department_id");
        return view("qec.old_cms_sc_te_reports.old_evaluation_reports")->with([
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'offer_type' => $offer_type
        ]);
    }


    public function oldCMSEvaluationProgramAjax(Request $request)
    {
        $input = $request->all();
        // dd($input->id);


        $progranAjax = DB::table('programs')
            ->where('faculty_id', $input['id'])
            ->select('program_id', 'program_name')
            ->get();
        //dd($progranAjax);
        $pro = '<option value="">Choose a Program</option>';
        foreach ($progranAjax as $p) {
            //dd($p);
            $pro .= '<option value="' . $p->program_id . '">' . $p->program_name . '</option>';
        }

        return $pro;
    }

    public function oldCMSEvaluationProgramStatistics(Request $request)
    {

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offer_type = $request->offer_type;
        $prog = $request->prog;
        //dd($input);


        $progStatistics = DB::select("select  offer_id,offer_type,Program_id,
 (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) as Program,
 (select count(offer_no) from course_offering_detail where offer_id=a.offer_id) as Offered_Courses,
 (select count(student_id) from student_course_reg_report where offer_no in (select offer_no from course_offering_detail where offer_id=a.offer_id)) Total_Registered
 from COURSE_OFFERING a
 where offer_type='" . $offer_type . "'
 and project_id='" . $project_id . "'
 and program_id in (select program_id from programs where faculty_id='" . $faculty_id . "') order by offer_id asc
");


        $project = DB::select("select * from projects where project_id='" . $project_id . "'");
        $faculty = DB::select("select * from faculties where faculty_id='" . $faculty_id . "'");

        //dd($faculty[0]->faculty);

        $current = date('Y/m/d');
        $start = date('Y/m/d');
        $end = date('Y/m/d');

        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('CE Statistics Program Wise');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);
        PDF::SetPageOrientation('A4');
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
        PDF::Image($userutl, 5, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';



        PDF::SetFont('times', '', 15);
        PDF::Text(24, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 13);
        PDF::Text(24, 10, "In Pursuit of Excellence");

        PDF::SetFont('times', '', 9);
        PDF::Text(24, 16, $project[0]->project);
        PDF::SetFont('times', '', 9);
        PDF::Text(24, 20, $faculty[0]->faculty);
        //                PDF::SetFont('times', '', 9);
        //                PDF::Text(24, 24, "Bachelor of Engineering In Mechanical Engineering");
        //                PDF::SetFont('times', '', 9);
        //                PDF::Text(24, 28, "Fall-2020");


        PDF::SetFont('times', '', 11);
        PDF::line(50, 38, 140, 38);
        PDF::Text(50, 33, "Course Evaluation Statistics Program Wise for " . $offer_type);




        $tbl = '
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
              <table>
        <tr>
            <th>S.No</th>
            <th>Offer ID</th>
            <th>Program Name</th>
            <th>Offered Courses</th>
            <th>Total Reg.</th>
            <th>Partial Evaluated</th>
            <th>Complete Evaluated</th>
            <th>Resp.%age</th>
        </tr>
    <tbody>';


        $sNo = 0; // Start from 0 so it increments correctly.
        $count = 0;

        foreach ($progStatistics as $key => $val) {

            $partial_eve = DB::select("select count(student_id) as partial from STD_TEACHER_EVA_STATISTICS where offer_no in (SELECT OFFER_NO FROM COURSE_OFFERING_DETAIL   WHERE OFFER_ID = '" . $val->offer_id . "') AND STATUS =  'Incomplete'");
            //dd($partial_eve);
            $complete_eve = DB::select("select count(student_id) as complete from STD_TEACHER_EVA_STATISTICS where offer_no in (SELECT OFFER_NO FROM COURSE_OFFERING_DETAIL   WHERE OFFER_ID ='" . $val->offer_id . "') AND STATUS =  'Completed'");
            //dd($val->offer_id,$partial_eve,$complete_eve);
            $tbl .= '<tr>
        <td>' . ++$key . '</td>
        <td>' . $val->offer_id . '</td>
        <td>' . $val->program . '</td>
        <td>' . $val->offered_courses . '</td>
        <td>' . $val->total_registered . '</td>
        <td>' . $partial_eve[0]->partial . '</td>
        <td>' . $complete_eve[0]->complete . '</td>';

            $total = $partial_eve[0]->partial + $complete_eve[0]->complete;
            $perc = ($total > 0) ? ($complete_eve[0]->complete / $total) * 100 : 0;

            $tbl .= '<td>' . round($perc, 2) . '</td>';

            $tbl .= '</tr>';
        }

        $tbl .= '</tbody></table>';





        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');

        $u = 'CE' . $offer_type;

        PDF::Output('HU-' . $u . '.pdf', 'I');
    }



    public function oldCMSTeacherEvaluationProgramStatistics(Request $request)
    {

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offer_type = $request->offer_type;
        $prog = $request->prog;
        //dd($request);

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.program_id', $prog)
            ->first();


        $progStatistics = DB::select("select  offer_id,offer_type,Program_id,
 (select nvl(program_short_name,program_name) from programs where program_id=a.program_id) as Program,
 (select count(offer_no) from course_offering_detail where offer_id=a.offer_id) as Offered_Courses,
 (select count(student_id) from student_course_reg_report where offer_no in (select offer_no from course_offering_detail where offer_id=a.offer_id)) Total_Registered
 from COURSE_OFFERING a
 where offer_type='" . $offer_type . "'
 and project_id='" . $project_id . "'
 and program_id in (select program_id from programs where faculty_id='" . $faculty_id . "') order by offer_id asc
");

        $project = DB::select("select * from projects where project_id='" . $project_id . "'");
        $faculty = DB::select("select * from faculties where faculty_id='" . $faculty_id . "'");


        $tbl = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 12px;">
        <tr style="background: #000; color:#fff">
            <th>S.No</th>
            <th>Offer ID</th>
            <th>Program Name</th>
            <th>Offered Courses</th>
            <th>Total Reg.</th>
            <th>Partial Evaluated</th>
            <th>Complete Evaluated</th>
            <th>Resp.%age</th>
        </tr>
    <tbody>';


        $sNo = 0; // Start from 0 so it increments correctly.
        $count = 0;
        $offered_courses = 0;
        $tot_reg = 0;
        $par_eva = 0;
        $com_eva = 0;
        $com_eva = 0;
        $per = 0;

        foreach ($progStatistics as $key => $val) {

            $partial_eve = DB::select("select count(student_id) as partial from STD_TEACHER_EVA_STATISTICS where offer_no in (SELECT OFFER_NO FROM COURSE_OFFERING_DETAIL   WHERE OFFER_ID = '" . $val->offer_id . "') AND STATUS =  'Incomplete'");
            //dd($partial_eve);
            $complete_eve = DB::select("select count(student_id) as complete from STD_TEACHER_EVA_STATISTICS where offer_no in (SELECT OFFER_NO FROM COURSE_OFFERING_DETAIL   WHERE OFFER_ID ='" . $val->offer_id . "') AND STATUS =  'Completed'");
            //dd($val->offer_id,$partial_eve,$complete_eve);

            $tbl .= '<tr>
        <td>' . ++$key . '</td>
        <td>' . $val->offer_id . '</td>
        <td>' . $val->program . '</td>
        <td align="center">' . $val->offered_courses . '</td>
        <td align="center">' . $val->total_registered . '</td>
        <td align="center">' . $partial_eve[0]->partial . '</td>
        <td align="center">' . $complete_eve[0]->complete . '</td>';

            //$total = $partial_eve[0]->partial + $complete_eve[0]->complete;
            $total = $complete_eve[0]->complete;

            //$perc = ($total > 0) ? ($complete_eve[0]->complete / $total) * 100 : 0;
            $perc = ($total > 0) ? ($complete_eve[0]->complete / $val->total_registered) * 100  : 0;

            $tbl .= '<td align="center">' . round($perc, 2) . '</td>';

            $tbl .= '</tr>';


            $offered_courses += $val->offered_courses;
            $tot_reg += $val->total_registered;
            $par_eva += $partial_eve[0]->partial;
            $com_eva += $complete_eve[0]->complete;
            $per += round($perc, 2);
            $percent = $per / count($progStatistics);
        }

        $tbl .= '<tr>
        <td></td>
        <td></td>
        <td></td>
        <td align="center"><strong>' . $offered_courses . '</strong></td>
        <td align="center"><strong>' . $tot_reg . '</strong></td>
        <td align="center"><strong>' . $par_eva . '</strong></td>
        <td align="center"><strong>' . $com_eva . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . round($percent) . '</strong></td>';

        $tbl .= '</tr>';

        $tbl .= '</tbody></table>';


        $data = [
            'pcv' => $tbl,
            'programs' => $program_detail,
            'programName' => ''
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.teacher_eva_statistic', $data)->setPaper('a4', 'portrait');


        return $pdf->stream('report.pdf');
    }


    public function oldCMSTeacherEvaluationStudentStatistics(Request $request)
    {

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offer_type = $request->offer_type;
        $prog = $request->prog;
        //dd($request);

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.program_id', $prog)
            ->first();


        $progStatistics = DB::select("SELECT
        a.student_id,
        se.student_name AS student_name,
        ser.program AS program_name,
        se.student_cell_no AS student_cell_no,
        COUNT(DISTINCT a.offer_no) AS total_courses,
        COUNT(DISTINCT ste.offer_no) AS evaluated_courses
    FROM
        student_course_reg_report a
    LEFT JOIN
        students_enrollment_report ser ON ser.student_id = a.student_id
    LEFT JOIN
        students_enrollment se ON se.student_id = a.student_id
    LEFT JOIN
        main_class_codes mc ON mc.class_code_id = se.class_code_id
    LEFT JOIN
        std_teacher_eva_statistics ste
        ON ste.student_id = a.student_id
        AND ste.status = 'Completed'
        AND ste.offer_id IN (
            SELECT offer_id
            FROM course_offering
            WHERE
                offer_type = '$offer_type'
                AND project_id = '$project_id'
                AND program_id IN (
                    SELECT program_id
                    FROM programs
                    WHERE
                        faculty_id = '$faculty_id'
                        AND (program_id = '$prog' OR NVL('$prog', 0) = 0)
                )
        )
    WHERE
        a.base_offer_id IN (
            SELECT offer_id
            FROM course_offering
            WHERE
                offer_type = '$offer_type'
                AND project_id = '$project_id'
                AND program_id IN (
                    SELECT program_id
                    FROM programs
                    WHERE
                        faculty_id = '$faculty_id'
                        AND (program_id = '$prog' OR NVL('$prog', 0) = 0)
                )
        )
    GROUP BY
        a.student_id, ser.program_id, se.student_name, se.status, se.student_cell_no, mc.class_code, mc.semester_id,ser.program
    ORDER BY
        mc.semester_id");


        $tbl = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 12px;">
        <tr style="background: #000; color:#fff">
            <th>S.No</th>
            <th>Student ID</th>
            <th width="25%">Student Name</th>
            <th>Student Cell No</th>
            <th>Registered Courses</th>
            <th>Evaluated Courses</th>
            <th>Difference Courses</th>
        </tr>
    <tbody>';


        $tot_reg = 0;
        $eva_course = 0;
        $diff_tot = 0;


        foreach ($progStatistics as $key => $val) {

            $diff_course = $val->total_courses - $val->evaluated_courses;

            $tbl .= '<tr>
        <td align="center">' . ++$key . '</td>
        <td align="center">' . $val->student_id . '</td>
        <td>' . $val->student_name . '</td>
        <td align="center">' . $val->student_cell_no . '</td>
        <td align="center">' . $val->total_courses . '</td>
        <td align="center">' . $val->evaluated_courses . '</td>
        <td align="center">' . $diff_course . '</td>';

            $tbl .= '</tr>';


            $tot_reg += $val->total_courses;
            $eva_course += $val->evaluated_courses;
            $diff_tot += $diff_course;
        }

        $tbl .= '<tr>
        <td></td>
        <td></td>
        <td></td>
        <td align="center"></td>
        <td align="center"><strong>' . $tot_reg . '</strong></td>
        <td align="center"><strong>' . $eva_course . '</strong></td>
        <td align="center"><strong>' . $diff_tot . '</strong></td>';

        $tbl .= '</tr>';

        $tbl .= '</tbody></table>';


        $data = [
            'pcv' => $tbl,
            'programs' => $program_detail,
            'programName' => $progStatistics[0]->program_name
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.teacher_eva_statistic', $data)->setPaper('a4', 'portrait');


        return $pdf->stream('report.pdf');
    }


    public function oldCMSAluminiSurveyReport(Request $request)
    {

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offer_type = $request->offer_type;
        $prog = $request->prog;
        //dd($request);

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.program_id', $prog)
            ->first();


        $progStatistics = DB::select("SELECT pg.program_name, mcc.class_code,COUNT (se.student_id) Total_Filled,
         (select  faculty from faculties where   faculty_id = pg.FACULTY_ID)Faculty,PASSING_DEGREE_YEAR Passing_Year
    FROM students_enrollment se,
         main_class_codes mcc,
         programs pg,
       ALUMINI_SURVEY_v1 a
   WHERE se.class_code_id = mcc.class_code_id
     AND mcc.program_id = pg.program_id
     AND (pg.faculty_id = '$faculty_id' or '$faculty_id' is null)
     AND se.student_id = a.student_id
GROUP BY pg.program_name, mcc.class_code,pg.FACULTY_ID,mcc.YEAR,PASSING_DEGREE_YEAR");


        $tbl = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 12px;">
        <tr style="background: #000; color:#fff">
            <th width="5%">S.No</th>
            <th width="47%">Program Name</th>
            <th width="24%">Class Code</th>
            <th width="10%">Passing Year</th>
            <th width="14%">Survey Form Filled</th>
        </tr>
    <tbody>';

        foreach ($progStatistics as $key => $val) {

            $tbl .= '<tr>
        <td align="center">' . ++$key . '</td>
        <td>' . $val->program_name . '</td>
        <td align="center">' . $val->class_code . '</td>
        <td align="center">' . $val->passing_year . '</td>
        <td align="center">' . $val->total_filled . '</td>';

            $tbl .= '</tr>';
        }

        $tbl .= '</tbody></table>';


        $data = [
            'pcv' => $tbl,
            'programs' => $program_detail,
            'programName' => $progStatistics[0]->faculty
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.teacher_eva_statistic', $data)->setPaper('a4', 'portrait');


        return $pdf->stream('report.pdf');
    }


    public function oldCMSStudentEvaGraph(Request $request)
    {

        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $ot = $request->offer_type;
        $prog = $request->prog;

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');

        $query = DB::select("select
offer_no,
course_id,a.emp_id,
(select emp_name from employees where emp_id = a.emp_id) as Teacher_Name,
(select course_title from courses where course_id=a.course_id) as Course_title , 'Download' as download
from std_course_evaluation_done a
where type='Radio Button'
and offer_id in (select offer_id from course_offering
where offer_type='$ot' and project_id='$project_id'
                            and program_id in (select program_id from programs where faculty_id='$faculty_id' and (program_id='$faculty_id'  or nvl('$prog',0)=0))
                           )
group by course_id,offer_no,emp_id");

        return view('qec.course_evaluation_parameters.course_evaluation_graph')->with([
            'query' => $query,
            'projects_list' => $projects_list,
            'faculty' => $faculty,
            'offer_type' => $offer_type
        ]);
    }
}
