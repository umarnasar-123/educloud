<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgProgram;
use App\Models\College\ClgStdEduDoc;
use App\Models\College\ClgStdType;
use App\Models\College\ClgClass;
use App\Models\College\ClgStudentAttendance;
use App\Models\College\ClgStudentFee;
use App\Models\EmployeesTiming;
use App\Models\Students\StudentEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\College\ClgStudent;
use App\Models\College\ClgStdParentInfo;
use App\Models\College\ClgStdSibling;
use App\Models\College\ClgStudentMark;
use Carbon\Carbon;
use NumberFormatter;
use Session;
use PDF;

class StdDashboardController extends Controller
{
    public function index()
    {
        $student = ClgStudent::where('status', 'Y')->with('program')->get();

        return view("college_dashboard.student_registration.clg_student_list", ['student' => $student]);
    }

    public function firstYear()
    {
        $first_year = ClgStudent::where('status', 'Y')->where('class', '1')->with('program')->get();

        return view("college_dashboard.student_registration.clg_first_std_list", ['first_year' => $first_year]);
    }

    public function notActive()
    {
        $not_active = ClgStudent::where('status', 'N')->with('program')->get();

        return view("college_dashboard.student_registration.clg_not_active_std", ['not_active' => $not_active]);
    }

    public function secondYear()
    {
        $second_year = ClgStudent::where('status', 'Y')->where('class', '2')->with('program')->get();
        
        return view("college_dashboard.student_registration.clg_std_second_list", ['second_year' => $second_year]);
    }

    public function clgAllStd()
    {
        $student = ClgStudent::with('program')->get();
        return view("college_dashboard.student_registration.all_std_list", ['student' => $student]);
    }

    public function create()
    {
        //dd('wait');
        $programs = ClgProgram::all();
        $classes = ClgClass::all();
        $std_types = ClgStdType::all();
        return view("college_dashboard.student_registration.std_registration", ['programs' => $programs, 'std_types' => $std_types, 'classes' => $classes]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'f_name' => 'required|string|max:255',
            'religion' => 'required|string',
            'nationality' => 'required|string',
            'gender' => 'required|string',
            'program_id' => 'required',
            'dob' => 'required|string',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            //$random=ran(1,3000);
            $pass = md5($request->password);
            $random_number = '';
            $dob = Carbon::parse($request->dob)->format('Y-m-d');
            $clg_student = ClgStudent::create(
                [
                    'program_id' => $request->program_id,
                    'enrolment_year' => $request->enrolment_year,
                    'last_pass_year' => $request->last_pass_year,
                    'marks' => $request->marks,
                    'name' => $request->name,
                    'f_name' => $request->f_name,
                    'gender' => $request->gender,
                    'religion' => $request->religion,
                    'nationality' => $request->nationality,
                    'last_class' => $request->last_class,
                    'last_board' => $request->last_board,
                    'division' => $request->division,
                    'last_sch_attended' => $request->last_sch_attended,
                    'std_type' => $request->std_type,
                    'blood_group' => $request->blood_group,
                    'guardian' => $request->guardian,
                    'class' => $request->class,
                    'status' => 'Y',
                    'dob' => $dob,
                    //                    'gr_no' => $request->enrolment_year+'-'+ran(1,3000)+$request->gr_no,
                    // 'phone' => $request->phone,
                    'gr_no' => $random_number . rand(1, 999) . $request->year . '-' . $request->enrolment_year . '-' . $request->gr_no,
                    'web_password' => $pass,

                ]
            );

            if ($request->file('std_image') != null) {
                $image = $request->file('std_image');
                $imagename = $clg_student->id . '.' . $image->extension();
                $image->move(public_path('clg_student_images'), $imagename);
                $clg_student->std_image = $imagename;
                $clg_student->save();
            }

            $clg_parent = ClgStdParentInfo::create(
                [
                    'std_id' => $clg_student->id,
                    'name' => $request->ff_name,
                    'occupation' => $request->f_occupation,
                    'qualification' => $request->f_qualification,
                    'address' => $request->f_address,
                    'phone' => $request->f_phone,
                    'tel_res' => $request->f_tel_res,
                    'tel_office' => $request->f_tel_office,
                    'email' => $request->f_email,
                    'type' => 'father',

                ]
            );
            $clg_parent = ClgStdParentInfo::create(
                [
                    'std_id' => $clg_student->id,
                    'name' => $request->m_name,
                    'occupation' => $request->m_occupation,
                    'qualification' => $request->m_qualification,
                    'address' => $request->m_address,
                    'phone' => $request->m_phone,
                    'tel_res' => $request->m_tel_res,
                    'tel_office' => $request->m_tel_office,
                    'email' => $request->m_email,
                    'type' => 'mother',

                ]
            );
            $s_dob = Carbon::parse($request->s_dob)->format('Y-m-d');

            foreach ($request['student_detail'] as $key => $value) {

                $clg_sibling = ClgStdSibling::create(
                    [
                        'std_id' => $clg_student->id,
                        'name' => $value['s_name'],
                        'dob' => $s_dob,
                        'class' => $value['s_class'],

                    ]
                );
            }

            //            *******************************************************
            if ($request->doc != null) {
                foreach ($request->doc as $docs) {
                    $document = ClgStdEduDoc::create(
                        [
                            'std_id' => $clg_student->id,
                            'doc_name' => $docs,
                            'status' => 'Y',

                        ]
                    );
                }
            } else {
                foreach ($request->doc as $docs) {
                    $document = ClgStdSibling::create(
                        [
                            'std_id' => $clg_student->id,
                            'status' => 'N',

                        ]
                    );
                }
            }

            // **************************************************************************
            return redirect()->back()->with('success', 'Student Created successfully');
        }
    }

    //    **************************************************************
    public function edit($id)
    {
        $student = ClgStudent::findorfail($id);
        $classes = ClgClass::all();
        $mother = ClgStdParentInfo::select('*')->where('std_id', $student->id)->where('type', 'mother')->get();
        $father = ClgStdParentInfo::select('*')->where('std_id', $student->id)->where('type', 'father')->get();
        $sibling = ClgStdSibling::where('std_id', $student->id)->get();
        $document = ClgStdEduDoc::where('std_id', $student->id)->get()->toArray();

        return view("college_dashboard.student_registration.clg_edit_student", ['student' => $student, 'mother' => $mother, 'father' => $father, 'sibling' => $sibling, 'document' => $document, 'classes' => $classes]);
    }

    //    ******************************************************************

    public function update(Request $request, $id)
    {

        $student = ClgStudent::findorfail($id);
        $father_info = ClgStdParentInfo::where('std_id', $student->id)->where('type', 'father')->first();
        $mother_info = ClgStdParentInfo::where('std_id', $student->id)->where('type', 'mother')->first();
        $document = new ClgStdEduDoc();
        $documents = $document->where('std_id', $student->id)->get();

        //    *****************************************************************************

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'f_name' => 'required|string|max:255',
            'religion' => 'required|string',
            'nationality' => 'required|string',
            'gender' => 'required|string',
            'program_id' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $dob = Carbon::parse($request->dob)->format('Y-m-d');
            $student->program_id = $request->program_id;
            $student->enrolment_year = $request->enrolment_year;
            $student->last_pass_year = $request->last_pass_year;
            $student->marks = $request->marks;
            $student->name = $request->name;
            $student->gender = $request->gender;
            $student->f_name = $request->f_name;
            $student->religion = $request->religion;
            $student->nationality = $request->nationality;
            $student->last_class = $request->last_class;
            $student->last_board = $request->last_board;
            $student->division = $request->division;
            $student->last_sch_attended = $request->last_sch_attended;
            $student->std_type = $request->std_type;
            $student->blood_group = $request->blood_group;
            $student->guardian = $request->guardian;
            $student->class = $request->class;
            $student->gr_no = $request->gr_no;
            $student->enrollment_no = $request->enrollment_no;
            $student->roll_no = $request->roll_no;
            $student->status = $request->status;
            $student->dob = $dob;
            $tests = $student->update();

            if (request()->has('std_image')) {
                $image = $request->file('std_image');
                $imagename = $student->id . '.' . $image->extension();
                $imagePath = $image->move(public_path('clg_student_images'), $imagename);
                $student->std_image = $imagename;
                $student->update();
            }
            // }
            $mother_info->std_id = $student->id;
            $mother_info->name = $request->m_name;
            $mother_info->occupation = $request->m_occupation;
            $mother_info->qualification = $request->m_qualification;
            $mother_info->address = $request->m_address;
            $mother_info->phone = $request->m_phone;
            $mother_info->tel_res = $request->m_tel_res;
            $mother_info->tel_office = $request->m_tel_office;
            $mother_info->email = $request->m_email;
            $mother_info->type = 'mother';
            $mother_info->save();

            $father_info->std_id = $student->id;
            $father_info->name = $request->ff_name;
            $father_info->occupation = $request->f_occupation;
            $father_info->qualification = $request->f_qualification;
            $father_info->address = $request->f_address;
            $father_info->phone = $request->f_phone;
            $father_info->tel_res = $request->f_tel_res;
            $father_info->tel_office = $request->f_tel_office;
            $father_info->email = $request->f_email;
            $father_info->type = 'father';
            $father_info->update();

            //        **********************************************************************
            $s_dob = Carbon::parse($request->s_dob)->format('Y-m-d');
            foreach ($request['student_detail'] as $key => $value) {

                if (isset($value['id'])) {
                    $clg_sibling = ClgStdSibling::findorfail($value['id']);
                    $clg_sibling->std_id = $student->id;
                    $clg_sibling->name = $value['s_name'];
                    $clg_sibling->dob = $s_dob;
                    $clg_sibling->class = $value['s_class'];
                    $test = $clg_sibling->update();
                } else {
                    $sale_dettail = ClgStdSibling::create(
                        [
                            'std_id' => $student->id,
                            'name' => $value['s_name'],
                            'dob' => $s_dob,
                            'class' => $value['s_class'],
                        ]
                    );
                }
            }

            // print_r($request->doc);die;
            $document->where('std_id', $student->id)->delete();
            if ($document == null) {

                foreach ($request->doc as $docs) {
                    // $documents->delete();
                    // $documents->std_id= $student->id;
                    $document->doc_name = $docs;

                    $document->status = 'Y';
                    // dd($document);
                    $document->save();
                }
            } else {
                foreach ($request->doc as $docs) {

                    $document = ClgStdEduDoc::create(
                        [
                            'std_id' => $student->id,
                            'doc_name' => $docs,
                            'status' => 'Y'
                        ]
                    );
                }
            }

            //        *****************************************************************************
            return redirect()->back()->with('success', 'Student Updated successfully');
        }
        //    **********************************************************************************
    }

    public function destroy($id)
    {
        $product = ClgStudent::find($id);
        $product->status = "N";
        $product->save();
        $student = ClgStudent::where('status', 'Y')->get();
        return view('college_dashboard.student_registration.clg_student_list', ['student' => $student])
            ->with('success', 'Student deleted successfully');
    }

    public function student_attendance()
    {
        $posts = [];
        $programs = ClgProgram::all();
        $students = ClgStudent::all();
        $classes = ClgClass::all();
        return view('college_dashboard.clg_std_attendance.clg_student_attendance', ['students' => $students, 'programs' => $programs, 'classes' => $classes, 'posts' => $posts]);
    }
    //    public function getClasses(Request $request){
    //        $input=$request->all();
    //        //dd($input['search_emp']);
    ////        dd($input);
    ////        $search_data=ClgStudent::with('std_class')->find($input['class']);
    //        $search_data=ClgStudent::where('class',$input['class_f'])->get();
    //
    ////        dd($input['search_emp']);
    ////        $search_data=ClgStudent::with('std_types')->find($input['std_id']);
    //
    //        $output = [
    //            'response' => [
    //                'code' => 200,
    //                'data'=>$search_data
    //            ]
    //        ];
    //        return response()->json($output);
    //
    //    }


    public function getClasses(Request $request)
    {
        // Get the search value from the request
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $searchclass = $request->input('searchemp');
        $searchprogram = $request->input('searchprogram');
        Session::forget('class');

        Session::put('class', $searchclass);
        // Search in the title and body columns from the posts table
        $posts = ClgStudent::where('class', $searchclass)->where('program_id', $searchprogram)->get();
        // Return the search view with the resluts compacted
        // $diff = $posts[0]->time_in->diff($posts[0]->time_out);
        return view('college_dashboard.clg_std_attendance.clg_student_attendance', ['posts' => $posts, 'classes' => $classes, 'programs' => $programs, 'searchedprogram' => $searchprogram, 'searchedclass' => $searchclass]);
    }

    public function storeAttendance(Request $request)
    {
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $contacts = [];
        $program1 = $request->searchedprogram;
        $class1 = $request->searchedclass;
        $std_ids = $request->get('std_id');
        $attendances = $request->get('attendance');
        //        $program = $request->get('searchprogram');
        //        $class = $request->get('searchemp');
        foreach ($std_ids as $i => $std_id) {
            $contacts[] = new ClgStudentAttendance([
                'std_id' => $std_id,
                'attendance' => $attendances[$i],
                //                'program_id' => $program[$i],
                //                'class_id' => $class[$i]
                //                'program__id' => $program1,
                //                'class_id' => $class1,
            ]);
        }
        $con = json_encode($contacts);
        $ter = json_decode($con);
        foreach ($ter as $key => $post) {
            $clg_attendance = ClgStudentAttendance::create(
                [
                    'std_id' => $post->std_id,
                    'attendance_date' => $request['attendance_date'],
                    'attendance' => $post->attendance,
                    'program__id' => $program1,
                    'class_id' => $class1,
                    //                    'std_attendances' => $post->attendance
                    // 'phone' => $request->phone,

                ]
            );
        }
        //        *********************************************************
        //        $aatendances = ClgStudentAttendance::saveMany($contacts);
        return redirect()->back()->with('success', 'Attendance Recorded successfully');
        //        return view('college_dashboard.student_registration.clg_student_attendance',['classes' =>$classes,'programs'=>$programs]);
    }

    //    }
    public function student_marks()
    {
        $posts = [];
        $students = ClgStudent::all();
        $programs = ClgProgram::all();
        $classes = ClgClass::all();
        return view('college_dashboard.student_registration.clg_student_exams', ['students' => $students, 'classes' => $classes, 'posts' => $posts, 'programs' => $programs]);
    }

    public function getPrograms(Request $request)
    {
        // Get the search value from the request
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $searchclass = $request->input('searchemp');
        $searchprogram = $request->input('searchprogram');
        Session::forget('class');

        Session::put('class', $searchclass);
        // Search in the title and body columns from the posts table
        $posts = ClgStudent::where('class', $searchclass)->where('program_id', $searchprogram)->get();
        // Return the search view with the resluts compacted
        // $diff = $posts[0]->time_in->diff($posts[0]->time_out);
        return view('college_dashboard.student_registration.clg_student_exams', ['posts' => $posts, 'classes' => $classes, 'programs' => $programs]);
    }

    public function storeMarks(Request $request)
    {
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $contacts = [];
        $std_ids = $request->get('std_id');
        $marks = $request->get('marks');
        $grades = $request->get('grades');
        $exam_date = $request->get('exam_date');
        foreach ($std_ids as $i => $std_id) {
            $contacts[] = new ClgStudentMark([
                'std_id' => $std_id,
                'marks' => $marks[$i],
                'grades' => $grades[$i],

            ]);
        }

        $con = json_encode($contacts);
        $ter = json_decode($con);

        foreach ($ter as $key => $post) {
            $clg_attendance = ClgStudentMark::create(
                [
                    'std_id' => $post->std_id,
                    'exam_date' => $request['exam_date'],
                    'marks' => $post->marks,
                    'grades' => $post->grades,

                ]
            );
        }
        return redirect()->back()->with('success', 'Marks Updated Successfully');
        //        *********************************************************
    }

    public  function getStudentReport($id)
    {
        $std = ClgStudent::find($id);
        $parents = ClgStdParentInfo::where('std_id', $std->id)->where('type', 'mother')->first();
        $parents_f = ClgStdParentInfo::where('std_id', $std->id)->where('type', 'father')->first();
        $siblings = ClgStdSibling::where('std_id', $std->id)->first();
            //        $fee=ClgStudentFee::find($std->id);
        ;

        $classes = ClgClass::where('id', $std->class)->first();
        $program = ClgProgram::where('id', $std->program_id)->first();
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 10);

        $logo = public_path("/assets/images/clg.png");

        PDF::Image($logo, 75, 1, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(87, 4, "HAMDARD UNIVERSITY");
        //
        PDF::SetFont('helvetica', '', 10);
        PDF::Text(90, 8, "In Pursuit of Excellence");

        PDF::SetFont('helvetica', 10);
        PDF::Text(87, 18, "STUDENT REPORT");

        PDF::SetFont('helvetica', 'B', 10);
        //        PDF::Text(4, 18, "Acc# : ");
        PDF::Text(4, 25, "PERSONAL INFORMATON : ");
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 30, 50, 30, $style7);
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(4, 34, "NAME : ");
        PDF::Text(4, 40, "FATHER NAME : ");
        PDF::Text(4, 46, "DATE OF BIRTH : ");
        PDF::Text(4, 52, "GENDER  : ");
        PDF::Text(4, 58, "BLOOD GROUP  : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(32, 34, '' . $std->name);
        PDF::Text(32, 40, '' . $std->f_name);
        PDF::Text(32, 46, '' . $std->dob);
        PDF::Text(32, 52, '' . $std->gender);
        PDF::Text(32, 58, '' . $std->blood_group);

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 70, 200, 70, $style7);
        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::SetFont('helvetica','R', 9);
        PDF::Text(107, 34, "PROGRAM : ");
        PDF::Text(107, 40, "CLASS   : ");
        PDF::Text(107, 46, "GR NO   : ");
        PDF::Text(107, 52, "GENDER  : ");
        PDF::Text(107, 58, "ENROLLMENT YEAR  : ");

        PDF::SetFont('helvetica', 'R', 8);
        //        PDF::SetFont('helvetica','R', 9);
        PDF::Text(142, 34, '' . $program->name);
        PDF::Text(142, 40, '' . $classes->class);
        PDF::Text(142, 46, '' . $std->gr_no);
        PDF::Text(142, 52, '' . $std->gender);
        PDF::Text(142, 58, '' . $std->enrolment_year);

        PDF::SetFont('helvetica', 'B', 10);
        //        PDF::Text(4, 18, "Acc# : ");
        PDF::Text(4, 80, "PREVIOUS QUALIFICATION : ");

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 85, 52, 85, $style7);
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(4, 89, "LAST CLASS : ");
        PDF::Text(4, 95, "LAST SCHOOL : ");
        PDF::Text(4, 101, "LAST PAST YEAR : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(32, 89, '' . $std->last_class);
        PDF::Text(32, 95, '' . $std->last_sch_attended);
        PDF::Text(32, 101, '' . $std->last_pass_year);

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 114, 200, 114, $style7);
        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::SetFont('helvetica','R', 9);
        PDF::Text(107, 89, "LAST BOARD : ");
        PDF::Text(107, 95, "OBTAINED MARKS  : ");
        PDF::Text(107, 101, "GRADE  : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(142, 89, '' . $std->last_board);
        PDF::Text(142, 95, '' . $std->marks);
        PDF::Text(142, 101, '' . $std->division);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(4, 123, "PARENTS / GUARDIAN INFORMATION : ");
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 128, 70, 128, $style7);
        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(4, 132, "FATHER INFO : ");
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(4, 141, "NAME  : ");
        PDF::Text(4, 147, "OCCUPATION  : ");
        PDF::Text(4, 153, "QUALIFICATION  : ");
        PDF::Text(4, 159, "CONTACT NO  : ");
        PDF::Text(4, 165, "EMAIL  : ");
        PDF::Text(4, 171, "ADDRESS  : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(32, 141, '' . $parents_f->name);
        PDF::Text(32, 147, '' . $parents_f->occupation);
        PDF::Text(32, 153, '' . $parents_f->qualification);
        PDF::Text(32, 159, '' . $parents_f->phone);
        PDF::Text(32, 165, '' . $parents_f->email);
        PDF::Text(32, 171, '' . $parents_f->address);
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 190, 200, 190, $style7);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(107, 132, "MOTHER INFO : ");
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(107, 141, "NAME  : ");
        PDF::Text(107, 147, "OCCUPATION  : ");
        PDF::Text(107, 153, "QUALIFICATION  : ");
        PDF::Text(107, 159, "CONTACT NO  : ");
        PDF::Text(107, 165, "EMAIL  : ");
        PDF::Text(107, 171, "ADDRESS  : ");
        //
        //        PDF::SetFont('helvetica','R', 9);
        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(142, 141, '' . $parents->name);
        PDF::Text(142, 147, '' . $parents->occupation);
        PDF::Text(142, 153, '' . $parents->qualification);
        PDF::Text(142, 159, '' . $parents->phone);
        PDF::Text(142, 165, '' . $parents->email);
        PDF::Text(142, 171, '' . $parents->address);

        PDF::SetFont('helvetica', 'B', 10);
        //        PDF::Text(4, 18, "Acc# : ");
        PDF::Text(4, 193, "SIBLINGS ENROLLED IN HAMDARD : ");
        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 198, 66, 198, $style7);
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(4, 202, "NAME  : ");
        PDF::Text(4, 208, "CLASS : ");
        PDF::Text(4, 214, "DATE  : ");

        PDF::SetFont('helvetica', 'R', 8);
        PDF::Text(32, 202, '' . $siblings->name);
        PDF::Text(32, 208, '' . $siblings->class);
        PDF::Text(32, 214, '' . $siblings->dob);

        //// ***************************************************************
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(275, 2, "Bank Copy");

        $logo = public_path("/assets/images/clg.png");

        PDF::Image($logo, 228, 3, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);
        PDF::SetAutoPageBreak($auto_page_break, $bMargin);
        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(239, 5, "HAMDARD UNIVERSITY");
        //
        PDF::SetFont('helvetica', '', 10);
        PDF::Text(240, 8, "In Pursuit of Excellence");
        //

        PDF::Output('Sale Tax Invoice - SL-IN-.pdf', 'I');
    }

    public function student_attendance_list()
    {
        $posts = [];
        $programs = ClgProgram::all();
        $students = ClgStudent::all();
        $classes = ClgClass::all();
        return view('college_dashboard.clg_std_attendance.clg_attendance_list', ['students' => $students, 'programs' => $programs, 'classes' => $classes, 'posts' => $posts]);
    }

    public function getAttendance(Request $request)
    {
        $searchdate = date('Y-M-d', strtotime($request->attendance_date));
        // Get the search value from the request
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $searchclass = $request->input('searchemp');
        $searchprogram = $request->input('searchprogram');
        //        $searchdate = $request->input('attendance_date');
        Session::forget('class');

        Session::put('class', $searchclass);
        // Search in the title and body columns from the posts table
        //        $posts = ClgStudentAttendance::where('class_id', $searchclass)->where('program__id', $searchprogram)->where('attendance_date',$searchdate)->get();
        $posts = DB::select("select clg_student_attendances.id,clg_student_attendances.std_id,clg_programs.name as program_name,clg_students.PROGRAM_ID,clg_students.name,clg_students.class,
clg_student_attendances.attendance,clg_student_attendances.attendance_date
from clg_student_attendances inner join clg_students on
clg_student_attendances.std_id = clg_students.id
inner join clg_programs on clg_programs.id = clg_students.program_id
where clg_students.PROGRAM_ID ='" . $searchprogram . "' and clg_students.class ='" . $searchclass . "' and
clg_student_attendances.attendance_date='" . $searchdate . "'");
        // Return the search view with the resluts compacted
        // $diff = $posts[0]->time_in->diff($posts[0]->time_out);
        return view('college_dashboard.clg_std_attendance.clg_attendance_list', ['posts' => $posts, 'classes' => $classes, 'programs' => $programs]);
    }

    public function clgStdMonthlyFeePackage()
    {

        return view('college_dashboard.apply_monthly_fee_package.clg_apply_monthly_fee_package');
    }

    public function clgStdMonthlyFeePackageApply(Request $request)
    {

        $userinfo = $request->session()->get('userinfo');
        $validator = Validator::make($request->all(), [
            'searchmonth' => 'required',
            'class' => 'required',
        ]);
        //dd($request);
        if ($validator->fails()) {
            //            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $v_no = null;
            $v_month = null;
            $v_for_month = null;
            $v_student_id = null;
            $v_semester_id = null;
            $v_amount = null;
            $v_transport_fee_id = null;
            //
            //

            $rs = DB::table('students_enrollment_report')
                ->join('students_enrollment', 'students_enrollment.student_id', '=', 'students_enrollment_report.student_id')
                ->where('students_enrollment_report.project_id', 12)
                ->where('students_enrollment_report.semester_id', $request->class)
                ->where('students_enrollment_report.status', 'Active')
                ->select('students_enrollment.student_id', 'students_enrollment.clg_fee_structure_id')
                ->get();
            // dd($rs);



            foreach ($rs as $j) {
                $v_amount = DB::table('students_enrollment')
                    ->where('student_id', $j->student_id)
                    ->value('clg_monthly_fee');
                // dd($v_amount);
                if (!$v_amount) {
                    $v_amount = DB::table('clg_fee_structures')
                        ->where('id', $j->clg_fee_structure_id)
                        ->max('amount');
                }
                //dd($v_amount);


                if ($request->searchmonth && $request->searchmonth && $v_amount) {
                    $v_month = date('Y-m', strtotime($request->searchmonth)) . '-1';
                    $v_for_month = date('Y-m', strtotime($request->searchmonth)) . '-1';
                    //                    dd($v_for_month);
                    //                dd($v_no);
                    $v_semester_id = DB::table('main_class_codes')
                        ->where('class_code_id', DB::table('students_enrollment')
                            ->where('student_id', $j->student_id)
                            ->value('class_code_id'))
                        ->value('semester_id');
                    //dd($v_semester_id);
                    //for ($i = 1; $i <= $v_no; $i++)
                    $check_monthlyfee_exist = DB::table('student_semester_fee')->where(['student_id' => $j->student_id, 'month' => $v_month])->first();
                    if (!isset($check_monthlyfee_exist)) {
                        DB::table('student_semester_fee')->insert([
                            'student_id' => $j->student_id,
                            'semester_id' => $v_semester_id,
                            //'for_month' => $v_for_month,
                            'installment_no' => 1,
                            'month' => $v_month,
                            'detail_account_id' => 2,
                            'amount' => $v_amount,
                            'entry_user' => $userinfo->emp_id,
                            'entry_date' => Carbon::now(),
                        ]);
                    }

                    //                    dd($tet);
                    //                        $tet = $v_for_month->addMonth();
                    //                    dd($tet);
                    //}
                }
            }
        }


        //        return view('transport_work.transport_apply_package.apply_transport_package',['apply_package'=>$apply_package]);
        return redirect()->back()->with('success', 'Package Applied successfully');
    }


    public function clgStdMonthlyFeeAllVouchersGenerate()
    {

        return view('college_dashboard.clg_monthly_all_std_fee_voc_generate.clg_all_std_monthly_voc');
    }

    public function clgStdMonthlyFeeAllVouchersGeneratePost(Request $request)
    {

        $userinfo = $request->session()->get('userinfo');
        //dd($userinfo->emp_id);
        $validator = Validator::make($request->all(), [
            'searchmonth' => 'required',
            'class' => 'required',
        ]);
        //dd($request);
        if ($validator->fails()) {
            //            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $v_no = null;
            $v_month = null;
            $v_for_month = null;
            $v_student_id = null;
            $v_semester_id = null;
            $v_amount = null;
            $v_transport_fee_id = null;
            //
            //

            $rs = DB::table('students_enrollment_report')
                ->join('students_enrollment', 'students_enrollment.student_id', '=', 'students_enrollment_report.student_id')
                ->where('students_enrollment_report.project_id', 12)
                ->where('students_enrollment_report.semester_id', $request->class)
                ->where('students_enrollment_report.status', 'Active')
                ->select('students_enrollment.student_id', 'students_enrollment.clg_fee_structure_id')
                ->get();
            // dd($rs);



            foreach ($rs as $j) {
                $student_id = $j->student_id;
                // Generate New Voucher Now  START
                $fee_balance_detail_acc_id_get = DB::select("select detail_account_id,nvl(sum(dr),0)-nvl(sum(cr),0) as balance from student_ledger1
    where student_id='" . $student_id . "'
    having nvl(sum(dr),0)-nvl(sum(cr),0)>0
    group by detail_account_id
    order by  detail_account_id");

                // -----generate the voucher_no first

                // -----assign min bank id by default to voucher
                $student_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

                $get_bank_id = DB::select("select min(detail_account_id) as v_bank_id
    from detail_chart_of_accounts
    where detail_account_id='1112'");
                //dd($get_bank_id);

                // OLD CODE START
                $v_c_no = DB::select('select voucher_no20.nextval from dual');
                $v_voucher_no = $v_c_no[0]->nextval . '' . date('y');

                // ------if some head has balane and overall balance is null then dont generate voucher
                $some_head_has_balance = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as v_balance from student_ledger where student_id='" . $student_id . "'");
                $data = [];
                // -------Generate the voucher now

                if ($some_head_has_balance[0]->v_balance > 0) {
                    foreach ($fee_balance_detail_acc_id_get as $key => $value) {
                        $sno = ++$key;

                        // $data[]=[
                        DB::table('student_bank_voucher_detail')->insert([
                            'student_id' =>  $student_id,
                            'project_id' =>  $student_info->project_id,
                            'class_code_id' =>  $student_info->class_code_id,
                            'voucher_no' =>  $v_voucher_no,
                            'bank_id' =>  $get_bank_id[0]->v_bank_id,
                            'entry_date' =>  date('Y-m-d'),
                            'issue_Date' =>  date('Y-m-d'),
                            'due_date' =>  date('Y-m-d', strtotime('+15 days')),
                            'sno' =>  $sno,
                            'detail_account_id' =>  $value->detail_account_id,
                            'amount' =>  $value->balance,
                            'entry_user' => $userinfo->emp_id,
                            'status' =>  'Pending',
                            'ledger_type' =>  'Fee Related',
                            'general_remarks' =>  date('F-Y', strtotime($request->searchmonth)),
                            'payment_method' =>  'Voucher'

                        ]);
                        // ];


                    }
                }
            }
        }


        return redirect('/clg_monthly_std_all_fee_vouchers_generate');
    }


    public function clgStdMonthlyFeeAllVouchersPdf()
    {


        return view('college_dashboard.clg_all_fee_vouchers_pdf.clg_all_fee_voucher_generate');
    }
    public function clgStdMonthlyFeeAllVouchersPdfPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'searchmonth' => 'required',
            'class' => 'required',
        ]);

        $monthly_date = date('Y-m-d', strtotime($request->searchmonth));




        //$check_monthlyfee=DB::table('student_bank_voucher_detail')->where(['issue_date'=>$monthly_date])->get();
        $check_monthlyfee = DB::table('student_bank_voucher_detail')
            ->join('students_enrollment_report', 'student_bank_voucher_detail.student_id', '=', 'students_enrollment_report.student_id')
            ->where('student_bank_voucher_detail.issue_date', $monthly_date)
            ->where('students_enrollment_report.project_id', 12)
            ->where('students_enrollment_report.semester_id', $request->class)
            ->select('student_bank_voucher_detail.voucher_no')
            ->groupBy('student_bank_voucher_detail.voucher_no')
            ->get();
        // dd($check_monthlyfee);
        foreach ($check_monthlyfee as $key => $val) {

            //dd($val->voucher_no);
            $id = $val->voucher_no;
            \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
            $get_student_id = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->first();
            $student_id = $get_student_id->student_id;
            $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_id . "'");
            $userinfo = session()->get('userinfo');
            $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $id . "'
        and student_id ='" . $student_id . "'");
            $voucher_detail_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $id)->get();

            $type_short_name = "FV";
            $type = 'Fee';

            //dd($student_in[0]->project_id);



            //PDF::reset();
            PDF::SetAuthor('HAMDARD INTERMEDIATE COLLEGE');
            PDF::SetTitle('Student ' . $type . ' Voucher');
            PDF::SetSubject('Student ' . $type . ' Voucher');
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
            // set font
            PDF::AddPage();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(55, 2, "Bank Copy");


            //$logo = public_path("/assets/images/favicon.png");
            $logo = public_path("/assets/images/clg.png");


            PDF::Image($logo, -4, 0, 27, 26, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $dates = date('Y-m-d', time());
            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(244, 9, "HAMDARD INTERMEDIATE COLLEGE");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(244, 13, "HAMDARD UNIVERSITY");

            PDF::Text(244, 17, '' . $student_in[0]->project_short_name . ' (' . $student_in[0]->faculty_short_name . ') - ' . $type_short_name . '');
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(18, 9, "HAMDARD INTERMEDIATE COLLEGE");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(18, 13, "HAMDARD UNIVERSITY");

            PDF::Text(18, 17, '' . $student_in[0]->project_short_name . ' (' . $student_in[0]->faculty_short_name . ') - ' . $type_short_name . '');
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(93, 9, "HAMDARD INTERMEDIATE COLLEGE");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(93, 13, "HAMDARD UNIVERSITY");

            PDF::Text(93, 17, '' . $student_in[0]->project_short_name . ' (' . $student_in[0]->faculty_short_name . ') - ' . $type_short_name . '');
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(168, 9, "HAMDARD INTERMEDIATE COLLEGE");
            PDF::SetFont('helvetica', '', 7.5);
            PDF::Text(168, 13, "HAMDARD UNIVERSITY");

            PDF::Text(168, 17, '' . $student_in[0]->project_short_name . ' (' . $student_in[0]->faculty_short_name . ') - ' . $type_short_name . '');

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 24, "Acc# : ");
            PDF::Text(1, 33, "PV No : ");

            PDF::Text(20, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
            PDF::Text(20, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));

            if (isset($payment[0]->bank_id)) {
                $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $payment[0]->bank_id)->first();
                if ($get_acc_no) {
                    $acc_no = $get_acc_no->account_no;
                    $branch_name = $get_acc_no->branch_name;
                } else {
                    $acc_no = "";
                    $branch_name = "";
                }
            }

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(18, 24, '' . $acc_no);
            PDF::Text(18, 28, '' . $branch_name);
            PDF::Text(18, 33, '' . $payment[0]->voucher_no);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 50, "Payment Method:");
            PDF::Text(25, 50, '' . $payment[0]->payment_method);
            if ($payment[0]->instrument_no != null) {
                PDF::Text(1, 55, "Instrument No: ");
                PDF::Text(20, 55, '' . $payment[0]->instrument_no);
                PDF::Text(1, 60, "Instrument Bank: ");
                PDF::Text(24, 60, '' . $payment[0]->instrument_bank);
            }
            if ($payment[0]->general_remarks != null) {
                PDF::Text(1, 65, "General");
                PDF::Text(1, 70, "Remarks:  ");
                // Trial
                $x = 18;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(1, 75, "Batch : ");
            PDF::Text(1, 80, "Std-ID  : ");
            PDF::Text(1, 85, "Name  : ");

            PDF::Text(18, 75, '' . $student_in[0]->class_code);
            PDF::Text(18, 80, '' . $student_in[0]->student_id);
            PDF::Text(18, 85, '' . $student_in[0]->student_name);

            $designation = '';
            $designationN = '';

            $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 12px;background-color: #ECEFF1;">
         <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
          <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>



          </tr>';

            $i = 0;
            $test = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }

                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
            </tr>';
                $test += $od->amount;
                $i++;
            }
            $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
            // dd($amountInWords);
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='' align='center'><b>" . number_format($test) . "</b></th></tr>";
            $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 1, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 194, 28, 194, $style7);
            $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(70, 194, 46, 194, $style8);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(5, 195, "Cashier's  Sign  ");
            PDF::Text(45, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(5, 200, '' . "By  " . $userinfo->emp_name);

            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(75.5, 0, 95, 100004, $style7);

            //Close and output PDF document

            // ***************************************************************
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(130, 2, "Office Copy");


            $logo = public_path("/assets/images/clg.png");


            PDF::Image($logo, 71, 0, 27, 26, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $auto_page_break = PDF::getAutoPageBreak();
            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 24, "Acc# : ");
            PDF::Text(76, 33, "PV No : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(98, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
            PDF::Text(98, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(95, 24, '' . $acc_no);
            PDF::Text(95, 28, '' . $branch_name);
            PDF::Text(95, 33, '' . $payment[0]->voucher_no);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::SetFont('helvetica', 'R', 8);
            //        *****************Payment Method*******************************************
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 50, "Payment Method:");
            PDF::Text(99, 50, '' . $payment[0]->payment_method);
            if ($payment[0]->instrument_no != null) {
                PDF::Text(76, 55, "Instrument No: ");
                PDF::Text(96, 55, '' . $payment[0]->instrument_no);
                PDF::Text(76, 60, "Instrument Bank: ");
                PDF::Text(98, 60, '' . $payment[0]->instrument_bank);
            }
            if ($payment[0]->general_remarks != null) {
                PDF::Text(76, 65, "General");
                PDF::Text(76, 70, "Remarks: ");
                // Trial
                $x = 93;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }
            //        *************************************************
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 75, "Batch  : ");
            PDF::Text(76, 80, "Std-ID  : ");
            PDF::Text(76, 85, "Name  : ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(93, 75, '' . $student_in[0]->class_code);
            PDF::Text(93, 80, '' . $student_in[0]->student_id);
            PDF::Text(93, 85, '' . $student_in[0]->student_name);
            $designation = '';
            $designationN = '';
            $designation = '<table border="1" cellpadding="3">
    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>
    </tr>';
            $i = 0;
            $test2 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }
                $test2 += $od->amount;
                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
            $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 76, 90, $designation, 0, 0, 0, true, '', true);

            PDF::SetFont('helvetica', 'R', 8);
            $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(77, 194, 106, 194, $style9);
            $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(120, 194, 145, 194, $style10);

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(76, 195, "Cashier's  Sign  ");

            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(120, 195, "Depositor's  Sign ");
            //
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(76, 200, '' . "By  " . $userinfo->emp_name);

            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(150.5, 0, 150, 9000, $style7);
            // ***************************************************************
            // ***************************************************************
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(205, 2, "Student File ");


            $logo = public_path("/assets/images/clg.png");


            PDF::Image($logo, 146, 0, 27, 26, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(151, 24, "Acc# : ");
            PDF::Text(151, 33, "PV No : ");
            //        ********************************************************************

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(178, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
            PDF::Text(178, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(175, 24, '' . $acc_no);
            PDF::Text(175, 28, '' . $branch_name);
            PDF::Text(175, 33, '' . $payment[0]->voucher_no);


            PDF::SetFont('helvetica', 'R', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(151, 50, "Payment Method: ");
            PDF::Text(174, 50, '' . $payment[0]->payment_method);
            if ($payment[0]->instrument_no != null) {
                PDF::Text(151, 55, "Instrument No: ");
                PDF::Text(170, 55, '' . $payment[0]->instrument_no);
                PDF::Text(151, 60, "Instrument Bank: ");
                PDF::Text(173, 60, '' . $payment[0]->instrument_bank);
            }
            if ($payment[0]->general_remarks != null) {
                PDF::Text(151, 65, "General");
                PDF::Text(151, 70, "Remarks:  ");
                // Trial
                $x = 166;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(151, 75, "Batch  : ");
            PDF::Text(151, 80, "Std-ID  : ");
            PDF::Text(151, 85, "Name  : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(166, 75, '' . $student_in[0]->class_code);
            PDF::Text(166, 80, '' . $student_in[0]->student_id);
            PDF::Text(166, 85, '' . $student_in[0]->student_name);
            //        *********************************************************
            $designation = '';
            $designationN = '';

            $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    </tr>';
            $i = 0;
            $test2 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }
                $test2 += $od->amount;
                $designation .= '<tr style="font-size: 10px;" >
            <td >' . $acc_title . '</td>
            <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }
            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test2) . "</b></th></tr>";
            $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 150.5, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(153, 194, 182, 194, $style22);
            $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(225, 194, 192, 194, $style27);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(151, 195, "Cashier's  Sign  ");
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(192, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(151, 200, '' . "By  " . $userinfo->emp_name);
            $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::SetFont('helvetica', 'B', 8);

            PDF::Text(272, 2, "Student Copy");



            $logo = public_path("/assets/images/clg.png");

            PDF::Image($logo, 221, 0, 27, 26, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            // get the current page break margin
            $bMargin = PDF::getBreakMargin();
            $auto_page_break = PDF::getAutoPageBreak();
            PDF::SetAutoPageBreak(false, 0);
            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();
            PDF::SetFont('helvetica', 'B', 8);
            PDF::SetFont('helvetica', '', 8);
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 24, "Acc# : ");
            PDF::Text(226, 33, "PV No : ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(241, 40, "Issued Date : " . date('d-M-Y', strtotime($payment[0]->issue_date)));
            PDF::Text(241, 44, "Due Date     : " . date('d-M-Y', strtotime($payment[0]->due_date)));
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(241, 24, '' . $acc_no);
            PDF::Text(241, 28, '' . $branch_name);
            PDF::Text(241, 33, '' . $payment[0]->voucher_no);
            PDF::SetFont('helvetica', 'R', 8);

            //        *****************Payment Method*******************************************
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 50, "Payment Method: ");
            PDF::Text(249, 50, '' . $payment[0]->payment_method);
            if ($payment[0]->instrument_no != null) {
                PDF::Text(226, 55, "Instrument No: ");
                PDF::Text(245, 55, '' . $payment[0]->instrument_no);
                PDF::Text(226, 60, "Instrument Bank: ");
                PDF::Text(248, 60, '' . $payment[0]->instrument_bank);
            }
            if ($payment[0]->general_remarks != null) {
                PDF::Text(226, 65, "General");
                PDF::Text(226, 70, "Remarks:  ");
                // Trial
                $x = 242;
                $y = 65;
                $maxWidth = 20;
                $maxHeight = 3;
                // Get the original text
                $text = $payment[0]->general_remarks;
                // Perform word wrapping
                $wrappedText = wordwrap($text, $maxWidth, "\n", true);
                // Split the wrapped text into an array of lines
                $lines = explode("\n", $wrappedText);
                // Output each line using Text() method with adjusted position
                foreach ($lines as $index => $line) {
                    $lineY = $y + ($index * $maxHeight);
                    PDF::Text($x, $lineY, $line);
                }
                // Trial
            }
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 75, "Batch : ");
            PDF::Text(226, 80, "Std-ID  : ");
            PDF::Text(226, 85, "Name  : ");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(242, 75, '' . $student_in[0]->class_code);
            PDF::Text(242, 80, '' . $student_in[0]->student_id);
            PDF::Text(242, 85, '' . $student_in[0]->student_name);

            $designation = '';
            $designationN = '';
            $designation = '<table border="1" cellpadding="3">
    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:195px;" ><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;" ><strong>Amount</strong></td>
    </tr>';

            $i = 0;
            $test4 = 0;
            foreach ($voucher_detail_get as $od) {
                if (isset($od->detail_account_id)) {
                    $get_acc_title = DB::table('detail_chart_of_accounts')->where('detail_account_id', $od->detail_account_id)->first();
                    $acc_title = $get_acc_title->detail_account_title;
                } else {
                    $acc_title = "";
                }

                $test4 += $od->amount;
                $designation .= '<tr style="font-size: 10px;">
        <td >' . $acc_title . '</td>
        <td>' . number_format($od->amount) . '</td>
                        </tr>';
                $i++;
            }

            $designation .= "<tr><th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:8px' colspan='8' align='center'><b>" . number_format($test4) . "</b></th></tr>";
            $designation .= '<tr>
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Words</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 152px;" align="right">' . $amountInWords . '</th></tr>';
            $designation .= '</table>';
            PDF::writeHTMLCell(75, 75, 225, 90, $designation, 0, 0, 0, true, '', true);
            PDF::SetFont('helvetica', 'R', 8);
            $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(226, 194, 255, 194, $style28);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(264, 194, 295, 194, $style16);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(226, 195, "Cashier's  Sign  ");
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(264, 195, "Depositor's  Sign ");
            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(226, 200, '' . "By  " . $userinfo->emp_name);
            $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
            PDF::line(225, 0, 225, 15000, $style7);
        }

        PDF::Output('Student Fee Voucher.pdf', 'I');
        //return view('college_dashboard.clg_all_fee_vouchers_pdf.clg_all_fee_voucher_generate');
    }


    public function clgProfileCreate(Request $request)
    {
        $data = "";
        $search_iquiry_id = "";
        if (isset($request->search)) {
            // dd($request->search);
            $search_iquiry_id = $request->search;
            $data = DB::table('admission_inquiry')->where('inquiry_id', $request->search)->first();
        }
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $today_enroll_std = StudentEnrollment::where('entry_user', $emp_id)->where('entry_date', date('Y-m-d'))->orderby('student_id', 'DESC')->get();

        return view('college_dashboard.new_clg_std_form.create_clg_std_profile', compact('today_enroll_std', 'data', 'search_iquiry_id'));
    }

    public function college_profile_store(Request $request)
    {
        //        dd($request);
        $program = DB::table('main_class_codes')->where('class_code_id', $request->class_code_id)->first();
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $last_std_id = StudentEnrollment::where('student_id', 'like', '%-' . $request->year . '%')->orderby('entry_date', 'desc')->orderBy('student_id', 'desc')->first();
        if (isset($last_std_id)) {
            $get_last_std_id = $last_std_id->student_id;
            $student_id = explode("-", $get_last_std_id);
            $new_std_id = $student_id[0] + 1 . '-' . $request->year . 'C';
        } else {
            $new_std_id = 1 . '-' . $request->year . 'C';
        }

        // Fetch the year from the request or use the current year
        $year = trim($request->year) ?: trim(Carbon::now()->format('Y'));

        // Query to get the maximum student_id for the given year
        $maxStudentId = DB::table('students_enrollment')
            ->select(DB::raw('nvl(max(to_number(substr(replace(student_id,\'S\',null),1,instr(replace(student_id,\'S\',null),\'-\',1,1)-1))),0) as max_id'))
            ->where(DB::raw('substr(replace(student_id,\'S\',null),-4)'), '=', $year)
            ->first();

        // Increment the roll number
        $v_roll = $maxStudentId->max_id + 1;

        // Create the new student_id
        $new_std_id = $v_roll . '-' . $year;
        // dd($new_std_id,$v_roll);

        $data = $request->all();
        $data = $request->except(['userinfo', 'year', '_token']);
        $data['student_id'] = $new_std_id;
        //         dd($data);

        StudentEnrollment::insert($data);

        return redirect('clg_student/profile/view?submitbtn=submitbtn&search_student=' . $new_std_id . '')->with('status', 'Student Added Successfully');
    }


    public function college_profile_view(Request $request)
    {
        $edit_std_info = false;

        $data = "";
        $student_id = "";
        $search_message = true;
        $emp_id = Auth::user()->emp_id;
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $request->search_student;

            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            // ->whereIn('program_id', function ($query) use ($emp_id) {
            //     $query->select('program_id')
            //         ->from(DB::raw("table(populate_programs('$emp_id'))"));
            // })


            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->orwhere('reg_no', $student_id)
                ->first();
            // dd($data,$student_id);
            $check_right_for_alumni = User::userhaspermission(10169);
            if ($check_right_for_alumni == true) {
                $edit_std_info = true;
            } elseif (isset($data->status)) {
                if ($data->status != "Alumni") {
                    $edit_std_info = true;
                }
            } else {
                $edit_std_info = false;
            }
        }
        // dd($data);
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }


        //dd($paginatedData);
        // dd($edit_std_info);


        return view('college_dashboard.new_clg_std_form.clg_view', compact(
            'data',
            'student_id',
            'show_all_view',
            'search_message',
            'edit_std_info'
        ));
    }

    public function college_profile_update(Request $request)
    {
        //         dd($request);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $student_id = base64_decode($request->student_id);
        // GET OLD ATTACHMENTS
        $old_attachment = StudentEnrollment::where('student_id', $student_id)->first();
        if (isset($old_attachment->attachments)) {
            foreach (json_decode($old_attachment->attachments) as $key => $value) {
                $student_attachment[] = $value;
            }
        }
        // GET OLD ATTACHMENTS

        if ($request->hasfile('student_documents')) {
            foreach ($request->file('student_documents') as $image) {
                // $ext=$image->getClientOriginalExtension();
                $file_extension = $image->extension();
                $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $student_id . '.' . $file_extension);
                $image->move(public_path() . '/students/university/' . $student_id . '/', $filename);
                $student_attachment[] = $filename;
            }
        }

        $input = $request->all();
        $input = $request->except(['student_documents', 'userinfo', '_token']);
        $student_id = base64_decode($input['student_id']);
        // Student Enrollment Table START
        $input['student_id'] = $student_id;
        $input['update_date'] = date('Y-m-d');
        $input['update_user'] = $emp_id;

        if (isset($input['reg_no'])) {
            $input['entry_user_enrollment'] = $emp_id;
        }


        if (isset($input['admission_date'])) {
            $input['admission_date'] = date('Y-m-d', strtotime($input['admission_date']));
        } else {
            $input['admission_date'] = null;
        }
        // Student Attachments
        if (isset($student_attachment)) {
            $input['attachments'] = json_encode($student_attachment);
        }
        // Student Attachments
        // dd($input);
        $data = StudentEnrollment::where('student_id', $student_id)->update($input);

        // Student Enrollment Table END

        return back()->with('status', 'Record Updated Successfully');
    }
}
