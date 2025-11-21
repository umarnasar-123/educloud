<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\File;
use SimpleXMLElement;
use Illuminate\Support\Facades\Storage;
use App\Exports\QBExport;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Arr;
use PragmaRX\Google2FAQRCode\Google2FA;
use PragmaRX\Google2FA\Google2FA as BaseGoogle2FA;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use ZipArchive;
use Illuminate\Support\Collection;
use App\Models\TempSyncX14;
use App\Models\QbExceptionEmp;
use App\Models\SacampusempWise;
use App\Models\QBSAFACULTIESWIES;
use App\Models\UacControl;




class QuestionManagementFESTController extends Controller
{

    // public function __construct()
    // {
    //     abort(403, 'Access to this action is temporarily disabled.');
    // }

    // public function __construct()
    // {
    //     if (!auth()->check() || !in_array(auth()->user()->id, [1, 5, 7])) {
    //         abort(403, 'Access to this controller is temporarily disabled.');
    //     }
    // }

    // public function __construct()
    // {
    //     $this->middleware(function ($request, $next) {
    //         $allowedEmpIds = [1004756, 1002845, 1003113, 1003683, 1005001, 1004067, 1004011];

    //         // Check if user is not logged in
    //         if (!auth()->check() || !in_array((int) auth()->user()->emp_id, $allowedEmpIds)) {
    //             return response()->view('qbank.errors.maintenance', [], 403);
    //         }

    //         return $next($request);
    //     });
    // }









    public function index(Request $request)
    {

        dd('working on');
        $emp_id = Auth::user()->emp_id;
        // $sirSamiId = Auth::user()->emp_id;

        // if (isset($request->status) && $request->status == 'New') {
        //     $data = DB::table('qb_questions_fest')
        //         ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //         ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //         ->where('qb_questions_fest.status', '=', 'New')
        //         ->where('user_id', '=', $emp_id)
        //         //            ->where('user_id', $user_id)
        //         ->orderBy('qb_questions_fest.id', 'asc')
        //         ->get();
        // } else if (isset($request->status) && $request->status == 'Rejected') {
        //     $data = DB::table('qb_questions_fest')
        //         ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //         ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //         ->where('qb_questions_fest.status', '=', 'New')
        //         ->where('user_id', '=', $emp_id)
        //         //            ->where('user_id', $user_id)
        //         ->orderBy('qb_questions_fest.id', 'asc')
        //         ->get();
        // } else if (isset($request->status) && $request->status == 'Approved') {
        //     $data = DB::table('qb_questions_fest')
        //         ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //         ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //         ->where('qb_questions_fest.status', '=', 'New')
        //         ->where('user_id', '=', $emp_id)
        //         //            ->where('user_id', $user_id)
        //         ->orderBy('qb_questions_fest.id', 'asc')
        //         ->get();
        // }
        // // else if($sirSamiId =='1005152'){
        // //     $data = DB::table('qb_questions_fest')
        // //     ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        // //     ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        // //     ->leftjoin('faculties','faculties.faculty_id', '=', 'qb_questions_fest.faculty_id' )
        // //     ->where('qb_questions_fest.status', '=', 'New')
        // //     ->where('user_id', '=', $emp_id)
        // //     //            ->where('user_id', $user_id)
        // //     ->orderBy('qb_questions_fest.id', 'asc')
        // //     ->get();
        // // }
        // else {
        //     $data = DB::table('qb_questions_fest')
        //         ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //         ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //         ->where('qb_questions_fest.status', '=', 'New')
        //         ->where('user_id', '=', $emp_id)
        //         //            ->where('user_id', $user_id)
        //         ->orderBy('qb_questions_fest.id', 'asc')
        //         ->get();
        // }

        return view('qbank.questions.questions_list_fest', ['data' => $data]);
    }


    function festOfferNoListByTeacher()
    {
        // $emp_id = auth()->user()->emp_id ?? '';
        // $offer_no_informations = DB::table('active_offerings')
        //  ->select('active_offerings.offer_no', 'faculties.faculty_short_name','faculties.faculty_id', 'programs.program_short_name', 'semesters.semester_name','active_offerings.course_title','active_offerings.course_id','active_offerings.teacher','active_offerings.offer_type')
        //     ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
        //     ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
        //     ->leftjoin('semesters', 'semesters.semester_id', '=', 'active_offerings.semester_id')
        //     ->where('emp_id', $emp_id)->get();

        $emp_id = auth()->user()->emp_id ?? '';

        $offer_no_informations = DB::table('active_offerings')
            ->select(
                'active_offerings.offer_no',
                'faculties.faculty_short_name',
                'faculties.faculty_id',
                'programs.program_short_name',
                'semesters.semester_name',
                'active_offerings.course_title',
                'active_offerings.course_id',
                'active_offerings.teacher',
                'active_offerings.offer_type',
                'active_offerings.program_id' // added for later use
            )
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->leftJoin('semesters', 'semesters.semester_id', '=', 'active_offerings.semester_id')
            ->where('emp_id', $emp_id)
            ->get();

        // Get course-wise question counts
        $course_ids = $offer_no_informations->pluck('course_id')->unique()->toArray();

        $questionCounts = DB::table('qb_questions_fest')
            ->select('course_id', DB::raw('count(*) as total'))
            ->whereIn('course_id', $course_ids)
            ->groupBy('course_id')
            ->pluck('total', 'course_id'); // [course_id => count]
        // dd($questionCounts );
        // Global switches
        $isExceptionUser = DB::table('qb_exception_emp')
            ->where('emp_id', $emp_id)
            ->where('status', 1)
            ->exists();

        $switch_On_Or_Off = DB::table('table_qb_on_off')->value('status');



        // dd($offer_no_informations );
        return view('qbank.questions.fest-offer-no-list-by-teacher', ['offer_no_informations' => $offer_no_informations, 'questionCounts' => $questionCounts, 'isExceptionUser' => $isExceptionUser, 'switch_On_Or_Off' => $switch_On_Or_Off]);
    }

    // qbank question image pdf generate
    public function generateQuestionImagetoPDF($questionbyImageId)
    {
        // $id =base64_decode($questionbyImageId);
        $id = base64_decode(hex2bin($questionbyImageId));
        // $id =$questionbyImageId;

        // Check if the view exists
        if (!isset($id)) {
            abort(404); // Redirect to 404 page if the view does not exist
        }

        $data = [
            'title' => 'Question Image',
            'image_path' => DB::table('qb_images_fest')->where('id', $id)->first(),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('qbank.questions.pdf.image_to_pdf_question_fest', $data);

        return $pdf->stream(time() . 'file.pdf');
    }

    public function create($offer_no)
    {
        $user = Auth::user();
        $offer_no = base64_decode($offer_no);
        $emp_id = auth()->user()->emp_id ?? '';
        $offer_no_by_info = DB::table('active_offerings')
            ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $offer_no)->first();
        // $offer_no= 13770;

        if ($user->faculty_id) {
            $get_topic_with_offer_no = DB::table('qb_fop_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_fop_course_with_topics.course_id')
                ->select(
                    'qb_fop_course_with_topics.course_code as topic_course_code',
                    'qb_fop_course_with_topics.topic_name',
                    'qb_fop_course_with_topics.id as topic_id',
                    'qb_fop_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_fop_course_with_topics.course_id', $offer_no_by_info->course_id)
                // ->where('qb_fop_course_with_topics.offer_type', $offer_no_by_info->offer_type)
                ->where('qb_fop_course_with_topics.project_id', $offer_no_by_info->project_id)->get();

            $get_dental_topic_with_offer_no = DB::table('qb_dental_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_dental_course_with_topics.course_id')
                ->select(
                    'qb_dental_course_with_topics.course_code as topic_course_code',
                    'qb_dental_course_with_topics.topic_name',
                    'qb_dental_course_with_topics.id as topic_id',
                    'qb_dental_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_dental_course_with_topics.course_id', $offer_no_by_info->course_id)
                ->where('qb_dental_course_with_topics.offer_type', $offer_no_by_info->offer_type)
                ->where('qb_dental_course_with_topics.program_id', $offer_no_by_info->program_id)
                ->where('qb_dental_course_with_topics.project_id', $offer_no_by_info->project_id)->get();
        }

        $get_topics_with_offer_no_course = isset($get_topic_with_offer_no) ? $get_topic_with_offer_no : [];
        $offer_no_by_info = DB::table('active_offerings')
            ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $offer_no)->first();

        $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')->where('program_id', $offer_no_by_info->program_id)->first();
        // $get_clo_plo_by_offer = DB::select(DB::raw('SELECT ROWIDTOCHAR(ROWID) AS row_id, t.* FROM "clo_plo_attainment" t WHERE "offer_no" = :offer_no'), [
        //     'offer_no' => $offer_no
        // ]);

        $get_clo_plo_by_offer = DB::table('course_outcomes')->where('course_id', $offer_no_by_info->course_id)->get();

        return view('qbank.questions.create_question_fest', ['offer_no_by_info' => base64_encode(json_encode($offer_no_by_info)), 'get_clo_plo_by_offer' => $get_clo_plo_by_offer, 'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y, 'get_topics_with_offer_no_course' => $get_topics_with_offer_no_course, 'get_dental_topic_with_offer_no' => $get_dental_topic_with_offer_no]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $cloValue = $request->obe_implementation == 'Y' ? explode("|", $request->Q_CLO_COLUMN) : [];
        $offer_no_info = json_decode(base64_decode($request->by_info));
        $currentYear = date("y");
        $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_info->course_id)->first();
        $input = $subject_name->course_code;
        $parts = explode("-", $input);

        if (count($parts) > 0) {
            $subject_short_name = $parts[0];
        } else {
            $subject_short_name = "";
        }

        $request->validate([
            'question' => 'required|string',        // Question required
            'opt1' => 'required|string',            // Option 1 (Answer 1) required
            'opt2' => 'required|string',            // Option 2 (Answer 2) required
            // Option 5 is optional
            'opt_status' => 'required|in:1,2,3,4,5', // Radio button required, must be one of the valid options
            'question_image_upload' => 'image|mimes:jpeg,png,jpg',
        ], [
            // Custom error messages
            'opt1.required' => 'Answer 1 is required.',
            'opt2.required' => 'Answer 2 is required.',
            'opt_status.required' => 'Please select at least one option.',
            'opt_status.in' => 'Please select a valid option.',
            'file.image' => 'Inavlid formate please use onle these jpeg,png,jpg formate '
        ]);
        $opt_status = $request->input('opt_status');  // specifically getting opt_status
        if (!$opt_status) {
            return redirect()->back()->withErrors('Please select at least one option.');
        }

        if ($offer_no_info->faculty_id == '4') {
            if (!$request->topic_name) {
                return redirect()->back()->withErrors('Please select topic.');
            }
        }

        $user_id = Auth::user()->emp_id;
        if ($request->hasFile("file")) {

            $imageName = date('YmdHis') . '.' . $request->file->extension();
            $request->file->move(public_path('qbank/fest_image_upload'), $imageName);
            $dataImageId = DB::table('qb_images_fest')->insertGetId([
                'question_image_upload' => $imageName,
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now(),
            ]);
        }

        $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_info->faculty_id)->first();

        $question_code = '';
        $values = array(
            "user_id" => $user_id,
            "program_id" => $offer_no_info->program_id,
            "faculty_id" => $offer_no_info->faculty_id,
            "course_id" => $offer_no_info->course_id,
            "project_id" => $offer_no_info->project_id,
            "question_code" => $question_code,
            "question" => NotificationHelper::customNcrypto($request->question, $secret->faculty_no),
            "sub_topic_name" => $request->sub_topic_name ?? null,
            "book_reference" => $request->book_reference ?? null,
            "difficulty_index" => $request->difficulty_index,
            "coginitive_level" => $request->coginitive_level ?? null,
            "importance" => $request->importance ?? null,
            'topic_name' => $request->topic_name ?? null,
            "status" => 'New',
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
            'q_clo_column' => $request->obe_implementation == 'Y' ? $cloValue[0] : null,
            'q_plo_column' => $request->obe_implementation == 'Y' ? $cloValue[1] : null,
            'q_marks' => $offer_no_info->program_id == '15' ? 1 : ($request->q_marks ?? null),
            'offer_no' => $offer_no_info->offer_no,
            'image_id' => isset($dataImageId) ? $dataImageId : null,
            'none_ob' => $request->obe_implementation == 'N' ? 'N' : 'Y',
            'fop_paper_type' => $request->paper_type ?? null,
            'offer_type' => $offer_no_info->offer_type,
            // 'q_type_term' =>  $offer_no_info->faculty_id != '1' ? ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')) : 'FINAL TERM',
            'q_type_term' => $offer_no_info->program_id == '15' ? 'ANNUAL' : ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')),
        );

        $data = DB::table('qb_questions_fest')->insertGetId($values);
        $ques_code = $subject_short_name . ($request->Q_CLO_COLUMN) . $request->Q_PLO_COLUMN . $currentYear . $data . ($offer_no_info->program_id == '15' ? 'DENT' : '');

        // image upload

        //Add Question Code
        $update_question_status = DB::table('qb_questions_fest')
            ->where('id', $data)
            ->update(['question_code' => $ques_code]);

        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status = 1 : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1 : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1 : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1 : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1 : $opt5_status = 0;

        $values = array(
            'q_id' => $data,
            'opt1' => $request->opt1,
            'opt1_status' => $opt1_status,
            'opt2' => $request->opt2,
            'opt2_status' => $opt2_status,
            'opt3' => $request->opt3,
            'opt3_status' => $opt3_status,
            'opt4' => $request->opt4,
            'opt4_status' => $opt4_status,
            'opt5' => $request->opt5,
            'opt5_status' => $opt5_status,
            'offer_no' => $offer_no_info->offer_no,
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now()
        );
        DB::table('qb_answers_fest')->insert($values);

        return redirect()->back()->with('success', 'Question Created Successfully');
    }

    public function update(Request $request, $id)
    {
        //        $question_code = 'asda';

        $values = array(
            // "program_id" => $request->program_id,
            // "module_id" =>$request->module_id,
            // "subject_id" =>$request->subject_id,
            // "question_code" =>$question_code,
            "question" => $request->question,
            'updated_by' => Auth::user()->emp_id ?? null,
            "topic_name" => $request->topic_name,
            "sub_topic_name" => $request->sub_topic_name,
            "book_reference" => $request->book_reference,
            "difficulty_index" => $request->difficulty_index,
            "coginitive_level" => $request->coginitive_level,
            "importance" => $request->importance,
            //            "status" => 'New',
            "updated_at" => Carbon::now()
        );

        $data = DB::table('qb_questions')
            ->limit(1)
            ->where('id', '=', $id)
            ->update($values);

        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status = 1 : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1 : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1 : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1 : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1 : $opt5_status = 0;

        $values = array(
            'opt1' => $request->opt1,
            'opt1_status' => $opt1_status,
            'opt2' => $request->opt2,
            'opt2_status' => $opt2_status,
            'opt3' => $request->opt3,
            'opt3_status' => $opt3_status,
            'opt4' => $request->opt4,
            'opt4_status' => $opt4_status,
            'opt5' => $request->opt5,
            'opt5_status' => $opt5_status,
        );
        DB::table('qb_answers')
            ->limit(5)
            ->where('q_id', '=', $id)
            ->update($values);

        return redirect()->route('questions-index')->with('success', 'Question Updated Successfully');
    }

    public function importQuestionsFest($offer_no)
    {
        $user = Auth::user();
        $offer_no = base64_decode($offer_no);
        $emp_id = auth()->user()->emp_id ?? '';
        $offer_no_by_info = DB::table('active_offerings')
            ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $offer_no)->first();
        // $offer_no= 13770;

        $isExceptionUser = QbExceptionEmp::where('emp_id', auth()->id())
            ->where('status', 1)
            ->exists();

        if ($offer_no_by_info->faculty_id != 4 || $isExceptionUser) {

            if ($user->faculty_id) {
                $get_topic_with_offer_no = DB::table('qb_fop_course_with_topics')
                    ->leftjoin('courses', 'courses.course_id', '=', 'qb_fop_course_with_topics.course_id')
                    ->select(
                        'qb_fop_course_with_topics.course_code as topic_course_code',
                        'qb_fop_course_with_topics.topic_name',
                        'qb_fop_course_with_topics.id as topic_id',
                        'qb_fop_course_with_topics.course_id as topic_course_id',
                        'courses.course_title'
                    )
                    ->where('qb_fop_course_with_topics.course_id', $offer_no_by_info->course_id)
                    // ->where('qb_fop_course_with_topics.offer_type', $offer_no_by_info->offer_type)
                    ->where('qb_fop_course_with_topics.project_id', $offer_no_by_info->project_id)->get();
                $get_dental_topic_with_offer_no = DB::table('qb_dental_course_with_topics')
                    ->leftjoin('courses', 'courses.course_id', '=', 'qb_dental_course_with_topics.course_id')
                    ->select(
                        'qb_dental_course_with_topics.course_code as topic_course_code',
                        'qb_dental_course_with_topics.topic_name',
                        'qb_dental_course_with_topics.id as topic_id',
                        'qb_dental_course_with_topics.course_id as topic_course_id',
                        'courses.course_title'
                    )
                    ->where('qb_dental_course_with_topics.course_id', $offer_no_by_info->course_id)
                    ->where('qb_dental_course_with_topics.offer_type', $offer_no_by_info->offer_type)
                    ->where('qb_dental_course_with_topics.program_id', $offer_no_by_info->program_id)
                    ->where('qb_dental_course_with_topics.project_id', $offer_no_by_info->project_id)->get();
            }

            $get_topics_with_offer_no_course = isset($get_topic_with_offer_no) ? $get_topic_with_offer_no : [];
            $offer_no_by_info = DB::table('active_offerings')
                ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                ->where('offer_no', $offer_no)->first();

            $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')->where('program_id', $offer_no_by_info->program_id)->first();
            // $get_clo_plo_by_offer = DB::select(DB::raw('SELECT ROWIDTOCHAR(ROWID) AS row_id, t.* FROM "clo_plo_attainment" t WHERE "offer_no" = :offer_no'), [
            //     'offer_no' => $offer_no
            // ]);

            $get_clo_plo_by_offer = DB::table('course_outcomes')->where('course_id', $offer_no_by_info->course_id)->get();

            return view('qbank.questions.fest.import_question_fest', ['offer_no' => $offer_no, 'offer_no_by_info' => base64_encode(json_encode($offer_no_by_info)), 'get_clo_plo_by_offer' => $get_clo_plo_by_offer, 'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y, 'get_topics_with_offer_no_course' => $get_topics_with_offer_no_course, 'get_dental_topic_with_offer_no' => $get_dental_topic_with_offer_no]);
        } else {
            return view('acl_old_new.access_denied');
        }
        // return view('qbank.questions.fest.import_question_fest', ['offer_no' => $offer_no]);
    }

    // public function importQuestionsPostFest(Request $request)
    // {
    //     //        dd($request);
    //     $offer_no = base64_decode($request->by_info) ?? '';
    //     // dd( $offer_no);
    //     $emp_id =auth()->user()->emp_id ?? '';
    //     $offer_no_by_info = DB::table('active_offerings')
    //     ->leftjoin('programs','programs.program_id', '=', 'active_offerings.program_id' )
    //     ->leftjoin('faculties','faculties.faculty_id', '=', 'active_offerings.faculty_id' )
    //     ->where('active_offerings.offer_no',$offer_no)->first();
    //     $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')->where('program_id',$offer_no_by_info->program_id)->first();

    //     $file = $request->file('file');
    //     if ($file) {
    //         $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
    //         $data = Excel::toArray([], $filePath);
    //         //            dd($data);

    //         for ($i = 1; $i < count($data[0]); $i++) {
    //             //                dd(trim($data[0][$i][1]));
    //             $values = array(
    //                 'question' => trim($data[0][$i][1]),
    //                 'coginitive_level' => $data[0][$i][2] ?? null,
    //                 'user_id' => Auth::user()->emp_id,
    //                 'program_id' => $offer_no_by_info->program_id,
    //                 'faculty_id' => $offer_no_by_info->faculty_id,
    //                 'course_id' => $offer_no_by_info->course_id,
    //                 'importance' => $data[0][$i][3] ?? null,
    //                 'difficulty_index' => $data[0][$i][4] ?? null,

    //                 'status' => 'New',
    //                 'created_at' =>  Carbon::now(),
    //                 'updated_at' =>  Carbon::now(),
    //                 'q_marks' => $data[0][$i][5],
    //                 'offer_no' => $offer_no_by_info->offer_no,
    //                 'none_ob' => $program_by_ob_implement_n_or_y->obe_implementation
    //             );

    //             $lastId =  DB::table('qb_questions')->insertGetId($values);
    //             $currentYear = date("y");
    //             $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_by_info->course_id)->first();
    //             $input = $subject_name->course_code;
    //             $parts = explode("-", $input);

    //             if (count($parts) > 0) {
    //                 $subject_short_name = $parts[0];
    //             } else {
    //                 $subject_short_name = "";
    //             }

    //             $ques_code = $subject_short_name.$program_by_ob_implement_n_or_y->obe_implementation .'IMP'. $currentYear .$data;

    //             //Add Question Code
    //             $update_question_status = DB::table('qb_questions')
    //                 ->where('id', $lastId)
    //                 ->update(['question_code' => $ques_code]);

    // $answerKey = trim($data[0][$i][6]);
    // $answerKey === 'A' ? $answerAStatus = 1 : $answerAStatus = 0;
    // $answerKey === 'B' ? $answerBStatus = 1 : $answerBStatus = 0;
    // $answerKey === 'C' ? $answerCStatus = 1 : $answerCStatus = 0;
    // $answerKey === 'D' ? $answerDStatus = 1 : $answerDStatus = 0;
    // $answerKey === 'E' ? $answerEStatus = 1 : $answerEStatus = 0;

    // $answers = array(
    //     'q_id' => $lastId,
    //     'opt1' => $data[0][$i][4],
    //     'opt1_status' => $answerAStatus,
    //     'opt2' => $data[0][$i][5],
    //     'opt2_status' => $answerBStatus,
    //     'opt3' => $data[0][$i][6],
    //     'opt3_status' => $answerCStatus,
    //     'opt4' => $data[0][$i][7],
    //     'opt4_status' => $answerDStatus,
    //     'opt5' => $data[0][$i][8],
    //     'opt5_status' => $answerEStatus,
    // );

    // $answersSave = DB::table('qb_answers')->insertGetId($answers);
    //         }
    //     }
    //     return redirect()->route('qbank.questions.fest.import_question_fest')->with('success', 'Question Created Successfully');
    // }

    // public function importQuestionsPostFest(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|file|mimes:xlsx,xls,csv',
    //     ]);

    //     $offer_no = base64_decode($request->by_info) ?? '';
    //     $emp_id = auth()->user()->emp_id ?? '';

    //     // Fetch offer details
    //     $offer_no_by_info = DB::table('active_offerings')
    //         ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
    //         ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
    //         ->where('active_offerings.offer_no', $offer_no)->first();

    //     $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')
    //         ->where('program_id', $offer_no_by_info->program_id)->first();

    //     $file = $request->file('file');
    //     $errors = []; // Initialize an array to collect errors

    //     if ($file) {
    //         $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
    //         $data = Excel::toArray([], $filePath);

    //         DB::transaction(function () use ($data, $offer_no_by_info, $program_by_ob_implement_n_or_y, &$errors) {
    //             for ($i = 1; $i < count($data[0]); $i++) {
    //                 // Data validation checks
    //                 $question = trim($data[0][$i][0]);
    //                 $cognitiveLevel = trim($data[0][$i][1]) ?? null;
    //                 $importance = trim($data[0][$i][8]) ?? null;
    //                 $difficultyIndex = trim($data[0][$i][9]) ?? null;
    //                 $qMarks = $data[0][$i][10];
    //                 // dd( $qMarks,$difficultyIndex, $cognitiveLevel, $question, $importance );
    //                 if (!is_numeric($qMarks) && Auth::user()->faculty_id != '4') {
    //                     $errors[] = "Row " . ($i + 1) . ": Missing required fields or Q_MARKS is not a number.";
    //                     continue; // Skip this iteration if there's an error
    //                 }
    //                 if (empty($difficultyIndex)) {
    //                     $errors[] = "Row " . ($i + 1) . ": Missing required difficultyIndex fields.";
    //                     continue; // Skip this iteration if there's an error
    //                 }
    //                 if (empty($question)) {
    //                     $errors[] = "Row " . ($i + 1) . ": Missing required question fields ";
    //                     continue; // Skip this iteration if there's an error
    //                 }

    //                 // Prepare values for insertion
    //                 $values = [
    //                     'question' => $question,
    //                     'coginitive_level' => $cognitiveLevel,
    //                     'user_id' => Auth::user()->emp_id,
    //                     'program_id' => $offer_no_by_info->program_id,
    //                     'faculty_id' => $offer_no_by_info->faculty_id,
    //                     'course_id' => $offer_no_by_info->course_id,
    //                     'importance' => $importance,
    //                     'difficulty_index' => $difficultyIndex,
    //                     'status' => 'New',
    //                     'created_at' => Carbon::now(),
    //                     'updated_at' => Carbon::now(),
    //                     'q_marks' =>  $qMarks ?? null,
    //                     'offer_no' => $offer_no_by_info->offer_no,
    //                     'none_ob' => $program_by_ob_implement_n_or_y->obe_implementation == 'N' ? 'N' : 'Y',
    //                 ];

    //                 try {
    //                     $lastId = DB::table('qb_questions_fest')->insertGetId($values);

    //                     $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_by_info->course_id)->first();
    //                     $input = $subject_name->course_code;
    //                     $parts = explode("-", $input);
    //                     $subject_short_name = count($parts) > 0 ? $parts[0] : "";

    //                     // Generate question code
    //                     $currentYear = date("y");
    //                     $ques_code = $subject_short_name . $program_by_ob_implement_n_or_y->obe_implementation . 'IMP' . $currentYear;

    //                     // Add Question Code
    //                     DB::table('qb_questions_fest')->where('id', $lastId)->update(['question_code' => $ques_code]);

    //                     // Determine answer statuses
    //                     $answerKey = trim($data[0][$i][7]);

    //                     $answerKey === 'A' ? $answerAStatus = 1 : $answerAStatus = 0;
    //                     $answerKey === 'B' ? $answerBStatus = 1 : $answerBStatus = 0;
    //                     $answerKey === 'C' ? $answerCStatus = 1 : $answerCStatus = 0;
    //                     $answerKey === 'D' ? $answerDStatus = 1 : $answerDStatus = 0;
    //                     $answerKey === 'E' ? $answerEStatus = 1 : $answerEStatus = 0;

    //                     $answers = array(
    //                         'q_id' => $lastId,
    //                         'opt1' => $data[0][$i][2],
    //                         'opt1_status' => $answerAStatus,
    //                         'opt2' => $data[0][$i][3],
    //                         'opt2_status' => $answerBStatus,
    //                         'opt3' => $data[0][$i][4],
    //                         'opt3_status' => $answerCStatus,
    //                         'opt4' => $data[0][$i][5],
    //                         'opt4_status' => $answerDStatus,
    //                         'opt5' => $data[0][$i][6],
    //                         'opt5_status' => $answerEStatus,
    //                     );
    //                     // dd($answers);
    //                     $answersSave = DB::table('qb_answers_fest')->insertGetId($answers);
    //                 } catch (\Exception $e) {
    //                     $errors[] = "Row " . ($i + 1) . ": Failed to insert question. Error: " . $e->getMessage();
    //                 }
    //             }
    //         });
    //     }

    //     // Redirect back with errors or success message
    //     if (!empty($errors)) {
    //         return redirect()->back()->with('errors', $errors);
    //     } else {
    //         return redirect()->back()->with('success', 'Questions created successfully');
    //     }
    // }  ye wala tha

    public function importQuestionsPostFest(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $offer_no = base64_decode($request->by_info) ?? '';
        $emp_id = auth()->user()->emp_id ?? '';
        $cloValue = $request->obe_implementation == 'Y' ? explode("|", $request->Q_CLO_COLUMN) : [];

        // Fetch offer details
        $offer_no_by_info = DB::table('active_offerings')
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('active_offerings.offer_no', $offer_no)->first();

        $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')
            ->where('program_id', $offer_no_by_info->program_id)->first();

        $file = $request->file('file');
        $errors = []; // Initialize an array to collect errors

        if ($file) {
            $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
            $data = Excel::toArray([], $filePath);

            try {
                DB::beginTransaction(); // Start transaction

                for ($i = 1; $i < count($data[0]); $i++) {
                    // Data validation checks
                    $question = preg_replace('/\s+/', ' ', trim($data[0][$i][0]));
                    $cognitiveLevel = preg_replace('/\s+/', ' ', trim($data[0][$i][1])) ?? null;
                    $importance = preg_replace('/\s+/', ' ', trim($data[0][$i][8])) ?? null;
                    if (isset($offer_no_by_info) && $offer_no_by_info->program_id == '15') {
                        $book_reference = preg_replace('/\s+/', ' ', trim($data[0][$i][9]));
                        $topic_code = preg_replace('/\s+/', ' ', trim($data[0][$i][10]));
                    } else {

                        $qMarks = preg_replace('/\s+/', ' ', trim($data[0][$i][9]));
                    }

                    if (empty($qMarks) && ($offer_no_by_info->faculty_id != '4' || $offer_no_by_info->program_id <> '15')) {
                        $errors[] = "Row " . ($i + 1) . ": Missing required Mark fields.";
                        continue;
                    }

                    // if (empty($qMarks) && $offer_no_by_info->faculty_id != '4') {
                    //     $errors[] = "Row " . ($i + 1) . ": Missing required Mark fields.";
                    //     continue; // Skip this iteration if there's an error
                    // }
                    // if (empty($difficultyIndex)) {
                    //     $errors[] = "Row " . ($i + 1) . ": Missing required difficultyIndex fields.";
                    //     continue; // Skip this iteration if there's an error
                    // }
                    if (empty($question)) {
                        $errors[] = "Row " . ($i + 1) . ": Missing required question fields.";
                        continue; // Skip this iteration if there's an error
                    }

                    // if (empty($qMarks) && $offer_no_by_info->program_id <> '15' ) {
                    //     $errors[] = "Row " . ($i + 1) . ": Missing required Mark fields.";
                    //     continue; // Skip this iteration if there's an error
                    // }

                    // Prepare values for insertion
                    $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_by_info->faculty_id)->first();
                    $values = [
                        'question' => NotificationHelper::customNcrypto($question, $secret->faculty_no),
                        'coginitive_level' => $cognitiveLevel,
                        'user_id' => Auth::user()->emp_id,
                        'program_id' => $offer_no_by_info->program_id,
                        'faculty_id' => $offer_no_by_info->faculty_id,
                        'course_id' => $offer_no_by_info->course_id,
                        'project_id' => $offer_no_by_info->project_id,
                        'importance' => $importance,
                        'book_reference' => $book_reference ?? null,
                        'status' => 'New',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'q_marks' => $offer_no_by_info->program_id == '15' ? '1' : ($qMarks ?? null),
                        'offer_no' => $offer_no_by_info->offer_no,
                        "difficulty_index" => $request->difficulty_index,
                        'topic_name' => isset($topic_code) ? $topic_code : (isset($request->topic_name) ? $request->topic_name : null),
                        'q_clo_column' => $request->obe_implementation == 'Y' ? $cloValue[0] : null,
                        'q_plo_column' => $request->obe_implementation == 'Y' ? $cloValue[1] : null,
                        'none_ob' => $request->obe_implementation == 'N' ? 'N' : 'Y',
                        // 'q_type_term' => $request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : ''),
                        // 'q_type_term' =>  $offer_no_by_info->program_id == '15' ? 'ANNUAL' : ($offer_no_by_info->faculty_id != '1' ? ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')) : 'FINAL TERM'),
                        'q_type_term' => $offer_no_by_info->program_id == '15' ? 'ANNUAL' : ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')),
                    ];

                    // Insert question and handle question code
                    $lastId = DB::table('qb_questions_fest')->insertGetId($values);

                    $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_by_info->course_id)->first();
                    $input = $subject_name->course_code;
                    $parts = explode("-", $input);
                    $subject_short_name = count($parts) > 0 ? $parts[0] : "-";

                    // Generate question code
                    $currentYear = date("y");
                    $ques_code = $subject_short_name . $program_by_ob_implement_n_or_y->obe_implementation . 'IMPEXCEL' . $currentYear . $lastId . ($offer_no_by_info->program_id == '15' ? 'DENTAL' : '');

                    DB::table('qb_questions_fest')->where('id', $lastId)->update(['question_code' => $ques_code]);

                    // Determine answer statuses
                    $answerKey = preg_replace('/\s+/', ' ', trim($data[0][$i][7]));
                    if (empty($answerKey)) {
                        $errors[] = "Row " . ($i + 1) . ": Missing required Answer fields.";
                        continue; // Skip this iteration if there's an error
                    }
                    $answerKey = preg_replace('/\s+/', ' ', trim($data[0][$i][7]));

                    $answerKey = strtoupper(preg_replace('/[^A-Z]/i', '', $answerKey));
                    if (!in_array($answerKey, ['A', 'B', 'C', 'D', 'E'])) {
                        $errors[] = "Row " . ($i + 1) . ": Invalid Answer Key '{$answerKey}' — only A, B, C, D, or E are allowed. Use capital letters only. No dots, commas, or brackets.";
                        continue;
                    }
                    $answers = [
                        'q_id' => $lastId,
                        'opt1' => preg_replace('/\s+/', ' ', trim($data[0][$i][2])),
                        'opt1_status' => $answerKey === 'A' ? 1 : 0,
                        'opt2' => preg_replace('/\s+/', ' ', trim($data[0][$i][3])),
                        'opt2_status' => $answerKey === 'B' ? 1 : 0,
                        'opt3' => preg_replace('/\s+/', ' ', trim($data[0][$i][4])),
                        'opt3_status' => $answerKey === 'C' ? 1 : 0,
                        'opt4' => preg_replace('/\s+/', ' ', trim($data[0][$i][5])),
                        'opt4_status' => $answerKey === 'D' ? 1 : 0,
                        'opt5' => preg_replace('/\s+/', ' ', trim($data[0][$i][6])),
                        'opt5_status' => $answerKey === 'E' ? 1 : 0,
                        'offer_no' => $offer_no_by_info->offer_no,
                    ];
                    DB::table('qb_answers_fest')->insert($answers);
                }

                if (!empty($errors)) {
                    throw new \Exception('Errors occurred during import.');
                }

                DB::commit(); // Commit transaction if all operations succeed
            } catch (\Exception $e) {
                DB::rollBack(); // Rollback all changes if an error occurs
                // $errors[] = "Transaction failed: " . $e->getMessage();
                $errors[] = "Transaction failed: Something went wrong";
            }
        }

        // Redirect back with errors or success message
        if (!empty($errors)) {
            return redirect()->back()->withErrors($errors);
        } else {
            return redirect()->back()->with('success', 'Questions created successfully.');
        }
    }

    // public function getModules(Request $request)
    // {
    //     $modules = DB::table('qb_modules')->where('program_id', '=', $request->program_id)->get();
    //     return response()->json($modules);
    // }

    // public function reviewQuestions(Request $request)
    // {
    //     if (isset($request->status) && $request->status == 'New') {
    //         $data = DB::table('qb_questions')
    //             ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
    //             ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
    //             ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
    //             ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //             ->where('qb_questions.status', '=', 'New')
    //             //            ->where('approval', '=', 'pending')
    //             //            ->where('user_id', $user_id)
    //             ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
    //             ->orderByDesc('qb_questions.id')
    //             ->get();
    //     } else if (isset($request->status) && $request->status == 'Rejected') {
    //         $data = DB::table('qb_questions')
    //             ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
    //             ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
    //             ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
    //             ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //             ->where('qb_questions.status', '=', 'Rejected')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             //            ->where('approval', '=', 'pending')
    //             //            ->where('user_id', $user_id)
    //             ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
    //             ->orderByDesc('qb_questions.id')
    //             ->get();
    //     } else if (isset($request->status) && $request->status == 'Approved') {
    //         $data = DB::table('qb_questions')
    //             ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
    //             ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
    //             ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
    //             ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //             ->where('qb_questions.status', '=', 'Approved')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             //            ->where('approval', '=', 'pending')
    //             //            ->where('user_id', $user_id)
    //             ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
    //             ->orderByDesc('qb_questions.id')
    //             ->get();
    //     } else {
    //         $data = DB::table('qb_questions')
    //             ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
    //             ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
    //             ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
    //             ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //             //            ->where('approval', '=', 'pending')
    //             //            ->where('user_id', $user_id)
    //             ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             ->orderByDesc('qb_questions.id')
    //             ->get();
    //     }

    //     return view('qbank.questions.questions_review', ['data' => $data]);
    // }

    // public function reviewEdit(Request $request, $id)
    // {
    //     $programs = DB::table('programs')->get();
    //     $data = DB::table('qb_questions')
    //         ->leftJoin('qb_answers', 'qb_answers.q_id', '=', 'qb_questions.id')
    //         ->where('qb_questions.id', '=', $id)
    //         ->select('qb_questions.*', 'qb_answers.id as ans_id', 'qb_answers.q_id', 'qb_answers.opt1', 'qb_answers.opt1_status', 'qb_answers.opt2', 'qb_answers.opt2_status', 'qb_answers.opt3', 'qb_answers.opt3_status', 'qb_answers.opt4', 'qb_answers.opt4_status', 'qb_answers.opt5', 'qb_answers.opt5_status')
    //         ->first();

    //     return view('qbank.questions.question_review_edit', ['programs' => $programs, 'data' => $data]);
    // }

    // public function reviewUpdate(Request $request, $id)
    // {
    //     $emp_id = Auth::user()->emp_id;
    //     $values = array(
    //         'status' => $request->status,
    //         'updated_by' => $emp_id,
    //         'q_note' => $request->q_note,
    //         'updated_at' => Carbon::now()
    //     );

    //     DB::table('qb_questions')
    //         ->limit(1)
    //         ->where('id', '=', $id)
    //         ->update($values);

    //     return redirect()->route('review-questions')->with('success', 'Question Updated Successfully');
    // }

    // public function getSubjects(Request $request)
    // {
    //     $subjects = DB::table('qb_subjects')
    //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //         //    ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=','qb_subjects.course_id')
    //         ->where('qb_subjects.module_id', '=', $request->module_id)
    //         ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title')
    //         ->orderBy('id', 'Asc')
    //         ->get();
    //     //     $subjects = DB::table('qb_subjects')
    //     // ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //     // ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=', 'qb_subjects.course_id')
    //     // ->where('qb_subjects.module_id', '=', $request->module_id)
    //     // ->select(
    //     //     'qb_subjects.*',
    //     //     'courses.course_id as cour_id',
    //     //     'courses.course_title',
    //     //     'qb_sub_subjects.sub_subject_name as subjectName'
    //     // )
    //     // ->orderBy('qb_subjects.id', 'asc')
    //     // ->get();

    //     return response()->json($subjects);
    // }

    // public function getSubject(Request $request)
    // {
    //     $subjects = DB::table('qb_subjects')
    //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //         ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.id', '=', 'qb_subjects.sub_course_id')
    //         ->where('qb_subjects.module_id', '=', $request->module_id)
    //         ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title', 'qb_sub_subjects.id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
    //         ->distinct()
    //         ->get();

    //     return response()->json($subjects);
    // }

    // public function delete($id)
    // {
    //     $question = DB::table('QB_QUESTIONS')
    //         ->where('id', $id)
    //         ->delete();

    //     $answers = DB::table('QB_ANSWERS')
    //         ->where('Q_ID', $id)
    //         ->delete();

    //     return redirect()->route('questions-index')->with('success', 'Question Deleted Successfully');
    // }

    // ==================== Q-bank duplication start work SA display faculties ====================

    // function getFaculty()
    // {
    //     $getFaculty = DB::table('qb_questions')
    //         ->select('employees.EMP_NAME', 'employees.EMP_ID')
    //         ->leftJoin('employees', 'qb_questions.USER_ID', '=', 'employees.EMP_ID')
    //         ->groupBy('employees.EMP_NAME', 'employees.EMP_ID')
    //         ->get();

    //     // echo '<pre>';
    //     // var_dump($getFaculty);
    //     // die;

    //     return view('qbank.question-duplication.faculty-list', ['getFaculty' => $getFaculty]);
    // }

    // function questionListEmployeeById($id)
    // {
    //     $empId = base64_decode($id) ?? 0;
    //     // $empId=$id ?? 0 ;
    //     // $empId=1005001;

    //     $getQuestionByEmployeeId = DB::table('qb_questions')
    //         ->select(
    //             'employees.EMP_ID as empid',
    //             'employees.EMP_NAME as empname',
    //             'qb_questions.*',
    //             'programs.PROGRAM_ID as programid',
    //             'programs.PROGRAM_NAME as programname',
    //             'qb_answers.Q_ID as QuestionID',
    //             'qb_answers.OPT1 as answeroption1',
    //             'qb_answers.OPT2 as answeroption2',
    //             'qb_answers.OPT3 as answeroption3',
    //             'qb_answers.OPT4 as answeroption4',
    //             'qb_answers.OPT5 as answeroption5',
    //             'qb_answers.OPT1_STATUS as optionstatus1',
    //             'qb_answers.OPT2_STATUS as optionstatus2',
    //             'qb_answers.OPT3_STATUS as optionstatus3',
    //             'qb_answers.OPT4_STATUS as optionstatus4',
    //             'qb_answers.OPT5_STATUS as optionstatus5',
    //             'qb_modules.id as module_id',
    //             'qb_modules.MODULE_NAME'
    //         )
    //         ->leftJoin('employees', 'qb_questions.USER_ID', '=', 'employees.EMP_ID')
    //         ->leftJoin('programs', 'qb_questions.program_id', '=', 'programs.PROGRAM_ID')
    //         ->leftJoin('qb_answers', 'qb_questions.ID', '=', 'qb_answers.Q_ID')
    //         ->leftJoin('qb_modules', 'qb_questions.module_id', '=', 'qb_modules.ID')
    //         ->where('qb_questions.USER_ID', $empId)
    //         ->where('qb_questions.DUPLICATION_STATUS', 'duplicate')
    //         ->orderBy('qb_questions.CREATED_AT', 'desc') // Assuming CREATED_AT is in qb_questions table
    //         // ->limit(100)
    //         ->get();

    //     $getQuestionByEmployeeId = $getQuestionByEmployeeId ?? [];

    //     // var_dump($getQuestionByEmployeeId->id);
    //     // die;
    //     return view('qbank.question-duplication.question-list-employee-by-id', ['getQuestionByEmployeeId' => $getQuestionByEmployeeId]);
    // }

    // function questionDuplicationUpdateStatus(Request $request)
    // {
    //     $questionId = $request->input('question_id');
    //     $status = $request->input('status');

    //     // Update the status in your database
    //     $question = DB::table('qb_questions')->where('id', $questionId)->first();

    //     if ($question) {
    //         switch ($status) {
    //             case 'duplicate':
    //                 DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status]);
    //                 break;
    //             case 'unique':
    //                 DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status, 'PERCENTAGE_SIMILARITY' => null, 'status' => 'Approved']);
    //                 break;
    //             case 'archive':
    //                 DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status]);
    //                 break;
    //         }

    //         return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    //     } else {
    //         // If the question with $questionId does not exist
    //         return response()->json(['success' => false, 'message' => 'Question not found'], 404);
    //     }
    // }

    // // =================== this function of seaching all dulpicate question ===================
    // function dulicationAndUniqueUpdate()
    // {
    //     // DB::table('qb_questions')->where('id', 10686)->update(['status' => 'Approved']);
    //     // DB::table('qb_questions')->where('id', 10691)->update(['status' => 'Approved']);
    //     // DB::table('qb_questions')->where('id', 10686)->update(['status' => 'New']);
    //     // DB::table('qb_questions')->where('id', 10691)->update(['status' => 'New']);

    //     // DB::table('qb_questions')->whereIn('id', [9029, 9027, 9026, 9028])->update(['status' => 'Approved']);
    //     // DB::table('qb_questions')->whereIn('id', [9029, 9027, 9026, 9028])->update(['status' => 'New']);

    //     // return 'done';
    //     // die;
    //     $batchSize = 60; // Further reduce the batch size
    //     $offset = 0;

    //     $similarGroups = []; // To keep track of groups of similar questions
    //     $allQuestions = []; // To keep track of all questions across batches

    //     do {
    //         $limit = $batchSize + $offset;
    //         $programs = DB::select('
    //             SELECT id, question FROM (
    //                 SELECT id, question, ROWNUM rnum
    //                 FROM (
    //                     SELECT id, question
    //                     FROM qb_questions
    //                     ORDER BY question
    //                 )
    //                 WHERE ROWNUM <= ?
    //             )
    //             WHERE rnum > ?', [$limit, $offset]);

    //         if (empty($programs)) {
    //             break; // Exit loop if no more records are fetched
    //         }

    //         $questions = [];
    //         foreach ($programs as $program) {
    //             $questions[] = ['id' => $program->id, 'question' => $program->question];
    //         }

    //         $startIndex = count($allQuestions); // Starting index for the current batch in the global array
    //         $allQuestions = array_merge($allQuestions, $questions); // Append current batch to global array

    //         // Compare questions within the current batch
    //         for ($i = 0; $i < count($questions); $i++) {
    //             for ($j = $i + 1; $j < count($questions); $j++) {
    //                 $similarity = $this->similarity_percentage($questions[$i]['question'], $questions[$j]['question']);
    //                 if ($similarity >= 90) {
    //                     $globalI = $startIndex + $i; // Adjust index to global array
    //                     $globalJ = $startIndex + $j; // Adjust index to global array

    //                     $foundInGroup = false;
    //                     foreach ($similarGroups as &$group) {
    //                         if (in_array($globalI, $group['indices']) || in_array($globalJ, $group['indices'])) {
    //                             $group['indices'][] = $globalI;
    //                             $group['indices'][] = $globalJ;
    //                             $group['indices'] = array_unique($group['indices']);
    //                             $group['similarities'][] = $similarity;
    //                             $foundInGroup = true;
    //                             break;
    //                         }
    //                     }
    //                     if (!$foundInGroup) {
    //                         $similarGroups[] = [
    //                             'indices' => [$globalI, $globalJ],
    //                             'similarities' => [$similarity]
    //                         ];
    //                     }
    //                 }
    //             }
    //         }

    //         $offset += $batchSize; // Move to the next batch

    //     } while (true);

    //     // Mark duplicates and unique questions
    //     $duplicateIds = [];
    //     $percentageMap = [];
    //     foreach ($similarGroups as $group) {
    //         foreach ($group['indices'] as $index) {
    //             $duplicateIds[] = $allQuestions[$index]['id'];
    //         }
    //         $averageSimilarity = array_sum($group['similarities']) / count($group['similarities']);
    //         foreach ($group['indices'] as $index) {
    //             $percentageMap[$allQuestions[$index]['id']] = $averageSimilarity;
    //         }
    //     }

    //     $duplicateIds = array_unique($duplicateIds);

    //     // Debugging
    //     echo '<pre>';
    //     print_r($duplicateIds[0]);
    //     // print_r($percentageMap[0]);
    //     echo '</pre>';
    //     // die;
    //     // Check if duplicateIds is not empty
    //     if (empty($duplicateIds)) {
    //         echo "No duplicates found.";
    //         die;
    //     }

    //     // Update the status in the database
    //     try {
    //         DB::beginTransaction();

    //         if (!empty($duplicateIds)) {
    //             foreach ($duplicateIds as $id) {
    //                 $percentage = $percentageMap[$id];
    //                 DB::table('qb_questions')->where('id', $id)->update(['DUPLICATION_STATUS' => 'duplicate', 'PERCENTAGE_SIMILARITY' => $percentage]);
    //             }
    //         }

    //         DB::table('qb_questions')->whereNotIn('id', $duplicateIds)->update(['DUPLICATION_STATUS' => 'unique']);

    //         DB::commit();
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         echo 'Error: ' . $e->getMessage();
    //         die;
    //     }
    //     return 'done';
    // }

    // // =================== this function of seaching new status dulpicate question using scan button ===================

    // function dulicationAndUniqueScanQuestion()
    // {
    //     $batchSize = 60; // Batch size for fetching records
    //     $offset = 0;

    //     $similarGroups = []; // To keep track of groups of similar questions
    //     $allQuestions = []; // To keep track of all questions across batches

    //     // Fetch questions from qb_questions with status 'new'
    //     $newQuestions = DB::select('SELECT id, question FROM qb_questions WHERE status = ?', ['New']);
    //     // dd( $newQuestions);
    //     if (empty($newQuestions)) {
    //         return redirect()->back()->with('error', "No duplication questions found.");
    //     }

    //     // Convert newQuestions to an associative array
    //     $newQuestionsArray = [];
    //     foreach ($newQuestions as $newQuestion) {
    //         $newQuestionsArray[] = ['id' => $newQuestion->id, 'question' => $newQuestion->question];
    //     }

    //     do {
    //         $limit = $batchSize + $offset;

    //         // Fetch records from qb_questions with DUPLICATION_STATUS as 'unique'
    //         $programs = DB::select('
    //             SELECT id, question FROM (
    //                 SELECT id, question, ROWNUM rnum
    //                 FROM (
    //                     SELECT id, question
    //                     FROM qb_questions
    //                     WHERE DUPLICATION_STATUS = \'unique\'
    //                     ORDER BY question
    //                 )
    //                 WHERE ROWNUM <= :limit
    //             )
    //             WHERE rnum > :offset', ['limit' => $limit, 'offset' => $offset]);

    //         if (empty($programs)) {
    //             break; // Exit loop if no more records are fetched
    //         }

    //         $questions = [];
    //         foreach ($programs as $program) {
    //             $questions[] = ['id' => $program->id, 'question' => $program->question];
    //         }

    //         // Compare each unique question with all new questions to find maximum similarity
    //         foreach ($questions as $q1) {
    //             $maxSimilarity = 0;

    //             foreach ($newQuestionsArray as $q2) {
    //                 $similarity = $this->similarity_percentage($q1['question'], $q2['question']);
    //                 if ($similarity > $maxSimilarity) {
    //                     $maxSimilarity = $similarity;
    //                 }
    //             }

    //             // Mark as 'duplicate' if maximum similarity is 90% or more, otherwise mark as 'unique'
    //             if ($maxSimilarity >= 90) {
    //                 DB::table('qb_questions')->where('id', $q1['id'])->where('status', 'New')->update(['DUPLICATION_STATUS' => 'duplicate', 'PERCENTAGE_SIMILARITY' => $maxSimilarity]);
    //             } else {
    //                 DB::table('qb_questions')->where('id', $q1['id'])->where('status', 'New')->update(['DUPLICATION_STATUS' => 'unique']);
    //             }
    //         }

    //         $offset += $batchSize; // Move to the next batch

    //     } while (true);

    //     // Redirect back with success message
    //     return redirect()->back()->with('success', "Duplication Questions Scanning completed. You can now check the list below.");
    // }

    // private function similarity_percentage($str1, $str2)
    // {
    //     $string1 = substr($str1, 0, 255); // Truncate $string1 to a maximum length of 255 characters
    //     $string2 = substr($str2, 0, 255); // Truncate $string2 to a maximum length of 255 characters

    //     $levenshtein = levenshtein($string1, $string2); // Calculate Levenshtein distance

    //     $maxLength = max(strlen($string1), strlen($string2));
    //     return (1 - $levenshtein / $maxLength) * 100;
    // }

    // function questionMultipleArchive(Request $request)
    // {
    //     $ids = $request->input('ids');
    //     if (!empty($ids)) {
    //         try {
    //             DB::beginTransaction();
    //             DB::table('qb_questions')
    //                 ->whereIn('id', $ids)
    //                 ->update(['status' => 'Archive']);
    //             DB::commit();
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             return response()->json(['success' => false, 'message' => 'An error occurred while archiving the questions.'], 500);
    //         }
    //     }
    //     return response()->json(['success' => true]);
    // }

    // function duplicateQuestionmultipleArchive(Request $request)
    // {
    //     $ids = $request->input('ids');

    //     if (!empty($ids)) {
    //         try {
    //             DB::beginTransaction();
    //             DB::table('qb_questions')
    //                 ->whereIn('id', $ids)
    //                 ->update(['DUPLICATION_STATUS' => 'archive']);
    //             DB::commit();
    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             return response()->json(['success' => false, 'message' => 'An error occurred while archiving the questions.'], 500);
    //         }
    //     }
    //     return response()->json(['success' => true]);
    // }

    // =============== upload teacher question  =================

    function qbank_offerno_list()
    {
        $emp_id = Auth::user()->emp_id;

        // $offer_no_get=DB::table('active_offerings')
        // ->select('active_offerings.*',
        //         'courses.course_id',
        //         'courses.course_title',
        //         'programs.program_id',
        //         'programs.program_name',
        //         'programs.program_short_name',
        // )
        // ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
        // ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')
        // ->where(['active_offerings.emp_id' => $emp_id,'programs.program_id' => 14 ])->get();

        $offer_no_get = DB::table('active_offerings')
            ->select(
                'active_offerings.*',
                'courses.course_id',
                'courses.course_title',
                'programs.program_id',
                'programs.program_name',
                'programs.program_short_name',
                'faculties.faculty_id',
                'faculties.faculty_short_name',
            )
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where(['active_offerings.emp_id' => $emp_id])->get();

        return view('qbank.questions.teacher-with-offerno-list', ['offer_no_get' => $offer_no_get]);
    }

    function qbank_offerno_list_create($offer_no)
    {
        $emp_id = auth()->user()->emp_id ?? '';
        // $emp_id =10171;
        $offer_no = base64_decode($offer_no);
        $program_ids = DB::table('active_offerings')->where(['emp_id' => $emp_id, 'offer_no' => $offer_no])->pluck('program_id');
        $program_ids = $program_ids->toArray(); // Convert the collection to an array
        $programs = DB::table('programs')->whereIn('program_id', $program_ids)->get();

        return view('qbank.questions.teacher-with-offerno-question-create', ['programs' => $programs, 'offer_no' => $offer_no]);
    }

    public function qbank_offerno_list_post(Request $request)
    {
        dd($request->all());
        $currentYear = date("y");
        $subject_name = DB::table('courses')->where('course_id', '=', $request->subject_id)->first();

        $input = $subject_name->course_code;
        $parts = explode("-", $input);

        if (count($parts) > 0) {
            $subject_short_name = $parts[0];
        } else {
            $subject_short_name = "";
        }

        $request->validate([
            'program_id' => 'required|integer',
            'module_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'question' => 'required|string',
            'coginitive_level' => 'required|string',
            'difficulty_index' => 'required|string',
            'importance' => 'required|string',
            //            'year' => 'required|string',
            'book_reference' => 'required|string',
            'topic_name' => 'required|string',
            //            'topic_id' => 'required|integer',
        ]);

        $sub_course_id = isset($request->sub_course_id) && $request->sub_course_id ? $request->sub_course_id : '';

        $user_id = Auth::user()->emp_id;

        $question_code = '';

        $values = array(
            "user_id" => $user_id,
            "program_id" => $request->program_id,
            "module_id" => $request->module_id,
            "subject_id" => $request->subject_id,
            "sub_subject_id" => $sub_course_id,
            "question_code" => $question_code,
            "question" => $request->question,
            "sub_topic_name" => $request->sub_topic_name,
            "topic_name" => $request->topic_name,
            "book_reference" => $request->book_reference,
            "difficulty_index" => $request->difficulty_index,
            "coginitive_level" => $request->coginitive_level,
            "importance" => $request->importance,
            "status" => 'New',
            'offer_no' => $request->offer_no,
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
        );

        $data = DB::table('qb_questions')->insertGetId($values);

        $module = DB::table('qb_modules')->where('id', '=', $request->module_id)->first();

        $ques_code = $subject_short_name . $module->year . $module->module_short_name . $currentYear . $data;

        //Add Question Code
        $update_question_status = DB::table('qb_questions')
            ->where('id', $data)
            ->update(['question_code' => $ques_code]);

        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status = 1 : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1 : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1 : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1 : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1 : $opt5_status = 0;

        $values = array(
            'q_id' => $data,
            'opt1' => $request->opt1,
            'opt1_status' => $opt1_status,
            'opt2' => $request->opt2,
            'opt2_status' => $opt2_status,
            'opt3' => $request->opt3,
            'opt3_status' => $opt3_status,
            'opt4' => $request->opt4,
            'opt4_status' => $opt4_status,
            'opt5' => $request->opt5,
            'opt5_status' => $opt5_status,
        );
        DB::table('qb_answers')->insert($values);

        return redirect()->route('questions-index')->with('success', 'Question Created Successfully');
    }

    public function getSubjectsbyOfferno(Request $request)
    {
        $emp_id = auth()->user()->emp_id ?? '';
        $subjects = DB::table('qb_subjects')
            ->select(
                'qb_subjects.*',
                'courses.course_id',
                'courses.course_title',
                'active_offerings.course_id',
            )
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_subjects.course_id')
            //    ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=','qb_subjects.course_id')
            ->where('qb_subjects.module_id', '=', $request->module_id)
            ->where('active_offerings.offer_no', $request->offer_no)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title')
            ->orderBy('qb_subjects.id', 'Asc')
            ->get();
        // dd($subjects);
        //     $subjects = DB::table('qb_subjects')
        // ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
        // ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=', 'qb_subjects.course_id')
        // ->where('qb_subjects.module_id', '=', $request->module_id)
        // ->select(
        //     'qb_subjects.*',
        //     'courses.course_id as cour_id',
        //     'courses.course_title',
        //     'qb_sub_subjects.sub_subject_name as subjectName'
        // )
        // ->orderBy('qb_subjects.id', 'asc')
        // ->get();

        return response()->json($subjects);
    }

    // qb_hierarchy system insert employees
    public function insertHierarchyWithMultipleLevels()
    {
        // Employees table se emp_id aur hod ko select karo
        $getFestActiveCourseIds = DB::table('active_offerings')
            ->select('course_id', DB::raw('COUNT(*) as total'))
            ->where('faculty_id', 1)
            ->groupBy('course_id')
            ->get();

        // Har employee ka emp_id aur hod ko qb_hierarchy table mein insert karo
        foreach ($getFestActiveCourseIds as $value) {
            for ($levelNo = 1; $levelNo <= 5; $levelNo++) {
                DB::table('qb_hierarchy')->insert([
                    'course_id' => $value->course_id,         // emp_id ko insert karo
                    'level_id' => null,          // hod ko level_id mein insert karo
                    'level_no' => $levelNo,                // level_no ko set karo (1 se 5)
                    'created_at' => now(),                 // timestamps ke liye
                    'updated_at' => now()
                ]);
            }
        }

        return "Data inserted successfully!";
    }

    // function get_qb_hierarchy()
    // {
    //     $getFestEmployees = DB::table('employees')
    //         ->select('emp_id', 'emp_name', 'father_name')
    //         ->where('faculty_id', 1)
    //         ->where('emp_status', 'Active')
    //         ->get();

    //     $get_qb_hierarchy = DB::table('qb_hierarchy')
    //         ->select(
    //             'qb_hierarchy.*',
    //             'courses.course_code',
    //             'courses.course_title',
    //             'employees.emp_id'
    //         )
    //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_hierarchy.course_id')  // Corrected the table name here
    //         ->leftJoin('employees', 'employees.emp_id', '=', 'qb_hierarchy.level_id')
    //         ->where('qb_hierarchy.level_no', 1)
    //         ->get();

    //         $getFestEmployees= [];
    //         $get_qb_hierarchy = [];

    //     return view('qbank.questions.qb_hierarchy.qb_hierarchy-list', ['get_qb_hierarchy' => $get_qb_hierarchy, 'getFestEmployees' => $getFestEmployees]);
    // }

    function get_qb_hierarchy()
    {
        // Get employees data (filtering is done once)
        $getFestEmployees = DB::table('employees')
            ->select('emp_id', 'emp_name', 'father_name')
            ->where('faculty_id', 1)
            ->where('emp_status', 'Active')
            ->get();

        // Get QB Hierarchy data and pluck selected level IDs only once
        $get_qb_hierarchy = DB::table('qb_hierarchy')
            ->select(
                'qb_hierarchy.*',
                'courses.course_code',
                'courses.course_title',
                'employees.emp_id'
            )
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_hierarchy.course_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'qb_hierarchy.level_id')
            ->where('qb_hierarchy.level_no', 1)
            ->where('courses.thy_or_lab', 'Theory')
            ->distinct()
            ->get();

        // Collect all selected level IDs once
        $selectedEmpIds = $get_qb_hierarchy->pluck('level_id')->toArray();

        return view('qbank.questions.qb_hierarchy.qb_hierarchy-list', [
            'get_qb_hierarchy' => $get_qb_hierarchy,
            'getFestEmployees' => $getFestEmployees,
            'selectedEmpIds' => $selectedEmpIds
        ]);
    }

    // FOP hierarchy system

    function get_fop_hierarchy()
    {
        $user = AUth::user();

        $get_qb_hierarchy = DB::table('qb_fop_hierarchies')
            ->select(
                'qb_fop_hierarchies.*',
                'courses.course_code',
                'courses.course_title',
                'employees.emp_id',
                'employees.emp_name'

            )
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_fop_hierarchies.course_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fop_hierarchies.emp_id')
            ->where('qb_fop_hierarchies.level_no', 1)
            // ->where('courses.thy_or_lab', 'Theory')
            ->where('qb_fop_hierarchies.faculty_id', $user->faculty_id)
            ->where('qb_fop_hierarchies.project_id', $user->project_id)
            ->distinct()
            ->get();

        return view('qbank.questions.qb_hierarchy.fop_qb_hierarchy_list', [
            'get_qb_hierarchy' => $get_qb_hierarchy
        ]);
    }

    // Fop approval course list start
    function fop_offerno_list_by_cource_program()
    {
        $emp_id = Auth::user()->emp_id;

        $get_qb_hierarchy_from_courseIds = DB::table('qb_fop_hierarchies')
            ->select(
                'course_id'
            )
            ->where('emp_id', $emp_id)
            ->where('level_no', 2)
            ->get();
        // Convert the collection to an array of course_ids
        $courseIds = $get_qb_hierarchy_from_courseIds->pluck('course_id')->toArray();

        // Now get the active offerings where program_id is in the fetched program_ids
        $getOffer_no_with_info = DB::table('active_offerings')
            ->select(
                'active_offerings.*',
                'programs.program_short_name',
                'courses.course_id',
                'courses.course_code',
                'courses.course_title',
                'faculties.faculty_short_name'
            )
            ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')  // Corrected the table name here
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->whereIn('active_offerings.course_id', $courseIds)
            ->get();

        return view('qbank.questions.fest.fop-offerno-list-by-program', ['getOffer_no_with_info' => $getOffer_no_with_info]);
    }

    // Fop approval course list end
    function qbank_multiple_hierarchy_update(Request $request)
    {
        $selectedData = $request->input('selectedData'); // Get the array of selected data

        foreach ($selectedData as $data) {
            $id = $data['id'];
            $emp_id = $data['emp_id'];

            if (!empty($id)) {
                try {
                    DB::beginTransaction();
                    DB::table('qb_hierarchy')
                        ->where('id', $id)
                        ->update(['level_id' => $emp_id]);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'An error occurred while updating the records.'], 500);
                }
            }
        }

        return response()->json(['success' => true]);
    }

    function qbank_single_hierarchy_update(Request $request)
    {
        $id = $request->input('id'); // Get the single row ID
        $emp_id = $request->input('emp_id'); // Get the selected emp_id

        if (!empty($id) && !empty($emp_id)) {
            try {
                DB::beginTransaction();

                // Update the record with the given id
                DB::table('qb_hierarchy')
                    ->where('id', $id)
                    ->update(['level_id' => $emp_id]);

                DB::commit();

                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'An error occurred while updating the record.'], 500);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid data provided.'], 400);
        }
    }

    function fest_offerno_list_by_program()
    {
        $emp_id = Auth::user()->emp_id;

        $get_qb_hierarchy_from_courseIds = DB::table('qb_hierarchy')
            ->select(
                'course_id'
            )
            ->where('level_id', $emp_id)
            ->where('level_no', 1)
            ->get();
        // Convert the collection to an array of course_ids
        $courseIds = $get_qb_hierarchy_from_courseIds->pluck('course_id')->toArray();

        // Now get the active offerings where program_id is in the fetched program_ids
        $getOffer_no_with_info = DB::table('active_offerings')
            ->select(
                'active_offerings.*',
                'programs.program_short_name',
                'courses.course_id',
                'courses.course_code',
                'courses.course_title',
                'faculties.faculty_short_name'
            )
            ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')  // Corrected the table name here
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->whereIn('active_offerings.course_id', $courseIds)
            ->get();

        return view('qbank.questions.fest.fest-offerno-list-by-program', ['getOffer_no_with_info' => $getOffer_no_with_info]);
    }

    function question_list_for_approval($offerno)
    {
        $offerno = base64_decode($offerno);
        // $offerno = 60901;

        $result_mid = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'FINAL TERM')
            ->first();

        $result_CLO_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_CLO_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();
        $result_topic_name_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $getQuestionByofferNo = DB::table('qb_questions_fest')
            ->select(
                'employees.emp_id as empid',
                'employees.emp_name as emp_name',
                'qb_questions_fest.*',
                'programs.program_id as programid',
                'programs.program_short_name as program_short_name',
                'faculties.faculty_short_name as faculty_short_name',
                'qb_answers_fest.id as answerid',
                'qb_answers_fest.q_id as questionid', // Correct column alias
                'qb_answers_fest.opt1 as answeroption1',
                'qb_answers_fest.opt2 as answeroption2',
                'qb_answers_fest.opt3 as answeroption3',
                'qb_answers_fest.opt4 as answeroption4',
                'qb_answers_fest.opt5 as answeroption5',
                'qb_answers_fest.opt1_status as optionstatus1',
                'qb_answers_fest.opt2_status as optionstatus2',
                'qb_answers_fest.opt3_status as optionstatus3',
                'qb_answers_fest.opt4_status as optionstatus4',
                'qb_answers_fest.opt5_status as optionstatus5',
                'qb_images_fest.id as imageId',
                'qb_images_fest.question_image_upload as imageName',
                'qb_fop_course_with_topics.course_code as topic_course_code',
                'qb_fop_course_with_topics.topic_name as topic_course_name',
            )
            ->leftjoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
            ->leftjoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
            ->leftjoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fest.topic_name')

            ->leftjoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
            ->leftjoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id') // Corrected leftJoin
            ->leftjoin('employees', 'qb_questions_fest.user_id', '=', 'employees.emp_id')
            ->where('qb_questions_fest.offer_no', '=', $offerno)
            ->where('qb_questions_fest.status', '<>', 'Archived')
            ->where('qb_questions_fest.status', '<>', 'Approved')
            ->orderBy('qb_questions_fest.id', 'asc')
            ->get();

        return view('qbank.questions.fest.fest-question-list-for-approval', ['data' => $getQuestionByofferNo, 'offerno' => $offerno, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final]);
    }

    public function updateFestQuestionStatus(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'id' => 'required|integer|exists:qb_questions_fest,id', // Validate that the question ID exists in the database
            'status' => 'required|string|in:Approved,Reverted,Archived' // Ensure that the status is one of these values
        ]);

        try {
            // Find the question by ID
            $question = DB::table('qb_questions_fest')->where('id', $request->id)->first();

            if ($question) {
                DB::table('qb_questions_fest')
                    ->where('id', $request->id)
                    ->update([
                        'status' => $request->status,
                        'edit_time' => $request->status == 'Reverted' ? Carbon::now() : DB::raw('edit_time'), // Keep edit_time unchanged unless Reverted
                        'created_at' => $request->status == 'Reverted' ? Carbon::now() : DB::raw('created_at'),
                        'UPDATED_BY' => Auth::user()->emp_id
                    ]);
                // Update the status field

                return response()->json([
                    'success' => true,
                    'message' => 'Question status updated successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Question not found!'
                ], 404);
            }
        } catch (\Exception $e) {
            // If something goes wrong, return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update question status!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function fest_questions_list_by_teacher($offerno)
    {
        $offerno = base64_decode($offerno);
        $emp_id = auth()->user()->emp_id ?? '';

        $result_mid = DB::table('qb_questions_fest')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('qb_questions_fest')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'FINAL TERM')
            ->first();

        $result_CLO_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_CLO_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $result_topic_name_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $result_Annual = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'ANNUAL')
            ->first();

        // $getQuestionByofferNo = DB::table('qb_questions_fest')
        //     ->select(
        //         'employees.emp_id as empid',
        //         'employees.emp_name as emp_name',
        //         'qb_questions_fest.*',
        //         'programs.program_id as programid',
        //         'programs.program_short_name as program_short_name',
        //         'faculties.faculty_short_name as faculty_short_name',
        //         'qb_answers_fest.id as answerid',
        //         'qb_answers_fest.q_id as questionid', // Correct column alias
        //         'qb_answers_fest.opt1 as answeroption1',
        //         'qb_answers_fest.opt2 as answeroption2',
        //         'qb_answers_fest.opt3 as answeroption3',
        //         'qb_answers_fest.opt4 as answeroption4',
        //         'qb_answers_fest.opt5 as answeroption5',
        //         'qb_answers_fest.opt1_status as optionstatus1',
        //         'qb_answers_fest.opt2_status as optionstatus2',
        //         'qb_answers_fest.opt3_status as optionstatus3',
        //         'qb_answers_fest.opt4_status as optionstatus4',
        //         'qb_answers_fest.opt5_status as optionstatus5',
        //         'qb_images_fest.id as imageId',
        //         'qb_images_fest.question_image_upload as imageName',
        //         'qb_fop_course_with_topics.course_code as topic_course_code',
        //         'qb_fop_course_with_topics.topic_name as topic_course_name',
        //         'qb_fop_course_with_topics.course_code as dental_topic_course_code',
        //         'qb_fop_course_with_topics.topic_name as dental_topic_course_name',
        //         'courses.course_title  as dental_course_title'
        //     )
        //     ->leftjoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //     ->leftjoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //     ->leftjoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
        //     ->leftjoin('qb_dental_course_with_topics', 'qb_dental_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
        //     ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //     ->leftjoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
        //     ->leftjoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id') // Corrected leftJoin
        //     ->leftjoin('employees', 'qb_questions_fest.user_id', '=', 'employees.emp_id')
        //     ->where('qb_questions_fest.offer_no', '=', $offerno)
        //     // ->where('qb_questions_fest.status', '<>', 'Approved')
        //     ->where('qb_questions_fest.status', '<>', 'Archived')
        //     ->where('qb_questions_fest.user_id', '=', $emp_id)
        //     // ->where('qb_questions_fest.id', '=', 1697 )
        //     ->orderBy('qb_questions_fest.id', 'asc')
        //     ->get();

        // return view('qbank.questions.fest.fest-question-list-by-teacher', ['data' => $getQuestionByofferNo, 'offerno' => $offerno, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final, 'result_Annual' => $result_Annual]);
        // $getQuestionByofferNo = DB::table('qb_questions_fest')
        //     ->select(
        //         'employees.emp_id as empid',
        //         'employees.emp_name as emp_name',
        //         'qb_questions_fest.*',
        //         'programs.program_id as programid',
        //         'programs.program_short_name as program_short_name',
        //         'faculties.faculty_short_name as faculty_short_name',
        //         'qb_answers_fest.id as answerid',
        //         'qb_answers_fest.q_id as questionid',
        //         'qb_answers_fest.opt1 as answeroption1',
        //         'qb_answers_fest.opt2 as answeroption2',
        //         'qb_answers_fest.opt3 as answeroption3',
        //         'qb_answers_fest.opt4 as answeroption4',
        //         'qb_answers_fest.opt5 as answeroption5',
        //         'qb_answers_fest.opt1_status as optionstatus1',
        //         'qb_answers_fest.opt2_status as optionstatus2',
        //         'qb_answers_fest.opt3_status as optionstatus3',
        //         'qb_answers_fest.opt4_status as optionstatus4',
        //         'qb_answers_fest.opt5_status as optionstatus5',
        //         'qb_images_fest.id as imageId',
        //         'qb_images_fest.question_image_upload as imageName',
        //         'qb_fop_course_with_topics.course_code as topic_course_code',
        //         'qb_fop_course_with_topics.topic_name as topic_course_name',
        //         'qb_fop_course_with_topics.course_code as dental_topic_course_code',
        //         'qb_fop_course_with_topics.topic_name as dental_topic_course_name',
        //         'courses.course_title as dental_course_title'
        //     )
        //     ->leftjoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
        //     ->leftjoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
        //     ->leftjoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
        //     ->leftjoin('qb_dental_course_with_topics', 'qb_dental_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
        //     ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
        //     ->leftjoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
        //     ->leftjoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
        //     ->leftjoin('employees', 'qb_questions_fest.user_id', '=', 'employees.emp_id')
        //     ->where('qb_questions_fest.offer_no', '=', $offerno)
        //     ->where('qb_questions_fest.status', '<>', 'Archived')
        //     ->where('qb_questions_fest.user_id', '=', $emp_id)
        //     ->orderBy('qb_questions_fest.id', 'asc');

        // $getQuestionByofferNo = $getQuestionByofferNo->get();

        // // Filter the data based on edit_time or created_at being more than 1 hour old
        // $getQuestionByofferNo = $getQuestionByofferNo->filter(function ($item) {
        //     // Check if edit_time exists and is greater than 1 hour ago
        //     $edit_time = $item->edit_time ? Carbon::parse($item->edit_time)->gt(now()->subHour()) : null;

        //     // Alternatively, check created_at if edit_time is not available
        //     $created_at = Carbon::parse($item->created_at)->gt(now()->subHour());

        //     // Only return items that have either edit_time or created_at within the last hour
        //     return $edit_time || $created_at;
        // });

        $getQuestionByofferNo = DB::table('qb_questions_fest')
            ->select(
                'employees.emp_id as empid',
                'employees.emp_name as emp_name',
                'qb_questions_fest.*',
                'programs.program_id as programid',
                'programs.program_short_name as program_short_name',
                'faculties.faculty_short_name as faculty_short_name',
                'qb_answers_fest.id as answerid',
                'qb_answers_fest.q_id as questionid',
                'qb_answers_fest.opt1 as answeroption1',
                'qb_answers_fest.opt2 as answeroption2',
                'qb_answers_fest.opt3 as answeroption3',
                'qb_answers_fest.opt4 as answeroption4',
                'qb_answers_fest.opt5 as answeroption5',
                'qb_answers_fest.opt1_status as optionstatus1',
                'qb_answers_fest.opt2_status as optionstatus2',
                'qb_answers_fest.opt3_status as optionstatus3',
                'qb_answers_fest.opt4_status as optionstatus4',
                'qb_answers_fest.opt5_status as optionstatus5',
                'qb_images_fest.id as imageId',
                'qb_images_fest.question_image_upload as imageName',
                'qb_fop_course_with_topics.course_code as topic_course_code',
                'qb_fop_course_with_topics.topic_name as topic_course_name',
                'qb_fop_course_with_topics.course_code as dental_topic_course_code',
                'qb_fop_course_with_topics.topic_name as dental_topic_course_name',
                'courses.course_title as dental_course_title'
            )
            ->leftjoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
            ->leftjoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
            ->leftjoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
            ->leftjoin('qb_dental_course_with_topics', 'qb_dental_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
            ->leftjoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
            ->leftjoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
            ->leftjoin('employees', 'qb_questions_fest.user_id', '=', 'employees.emp_id')
            ->where('qb_questions_fest.offer_no', '=', $offerno)
            ->where('qb_questions_fest.status', '<>', 'Archived')
            ->where('qb_questions_fest.user_id', '=', $emp_id)
            ->orderBy('qb_questions_fest.id', 'asc')
            ->get();
        // dd($getQuestionByofferNo);
        $expiredCount = 0;

        $getQuestionByofferNo->transform(function ($item) use (&$expiredCount) {
            $expireLimit = now()->subHours(2); // 2 ghante ka limit
            $editTime = $item->edit_time ? Carbon::parse($item->edit_time) : null;
            $createdAt = Carbon::parse($item->created_at);

            $item->is_expired = false;

            // if ($editTime && $editTime->lt($expireLimit)) {
            //     $item->is_expired = true;
            // } elseif (!$editTime && $createdAt->lt($expireLimit)) {
            //     $item->is_expired = true;
            // }

            // if ($item->is_expired) {
            //     $expiredCount++;
            // }

            return $item;
        });



        return view('qbank.questions.fest.fest-question-list-by-teacher', ['data' => $getQuestionByofferNo, 'expiredCount' => $expiredCount, 'offerno' => $offerno, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final, 'result_Annual' => $result_Annual]);

        // Return the filtered data to the view
        // return view('qbank.questions.fest.fest-question-list-by-teacher', ['data' => $getQuestionByofferNo, 'offerno' => $offerno,'expiredCount' => $expiredCount]);
    }

    // =========================   subjective paper start ====================
    public function facultyOfPharmacy_subjective_questions_list_by_teacher($offerno)
    {


        $offerno = base64_decode($offerno);
        $emp_id = auth()->user()->emp_id ?? '';

        $result_mid = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'FINAL TERM')
            ->first();

        $result_CLO_count_mid = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_CLO_count_final = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $result_topic_name_count_mid = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offerno) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $result_Annual = DB::table('QB_QUESTIONS_FOP_SUBJECTIVES')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offerno)
            ->where('q_type_term', 'ANNUAL')
            ->first();



        $getQuestionByofferNo = DB::table('qb_questions_fop_subjectives')
            ->select(
                'employees.emp_id as empid',
                'employees.emp_name as emp_name',
                'qb_questions_fop_subjectives.*',
                'programs.program_id as programid',
                'programs.program_short_name as program_short_name',
                'faculties.faculty_short_name as faculty_short_name',

                'qb_images_fop_subjectives.id as imageId',
                'qb_images_fop_subjectives.subjective_question_image_upload as imageName',
                'qb_fop_course_with_topics.course_code as topic_course_code',
                'qb_fop_course_with_topics.topic_name as topic_course_name',
            )
            ->leftjoin('programs', 'programs.program_id', '=', 'qb_questions_fop_subjectives.program_id')
            ->leftjoin('courses', 'courses.course_id', '=', 'qb_questions_fop_subjectives.course_id')
            ->leftjoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fop_subjectives.topic_name')

            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fop_subjectives.faculty_id')
            ->leftjoin('qb_images_fop_subjectives', 'qb_images_fop_subjectives.id', '=', 'qb_questions_fop_subjectives.image_id')
            ->leftjoin('employees', 'qb_questions_fop_subjectives.user_id', '=', 'employees.emp_id')
            ->where('qb_questions_fop_subjectives.offer_no', '=', $offerno)
            // ->where('qb_questions_fop_subjectives.status', '<>', 'Approved')
            ->where('qb_questions_fop_subjectives.status', '<>', 'Archived')
            ->where('qb_questions_fop_subjectives.user_id', '=', $emp_id)
            // ->where('qb_questions_fop_subjectives.id', '=', 1697 )
            ->orderBy('qb_questions_fop_subjectives.id', 'asc')
            ->get();

        $expiredCount = 0;

        $getQuestionByofferNo->transform(function ($item) use (&$expiredCount) {
            $expireLimit = now()->subHours(2); // 2 ghante ka limit
            $editTime = $item->edit_time ? Carbon::parse($item->edit_time) : null;
            $createdAt = Carbon::parse($item->created_at);

            $item->is_expired = false;

            if ($editTime && $editTime->lt($expireLimit)) {
                $item->is_expired = true;
            } elseif (!$editTime && $createdAt->lt($expireLimit)) {
                $item->is_expired = true;
            }

            if ($item->is_expired) {
                $expiredCount++;
            }

            return $item;
        });

        return view('qbank.questions.fest.fop-subjective-question-list-by-teacher', ['data' => $getQuestionByofferNo, 'expiredCount' => $expiredCount, 'offerno' => $offerno, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final, 'result_Annual' => $result_Annual]);

        // return view('qbank.questions.fest.fest-question-list-by-teacher', ['data' => $getQuestionByofferNo, 'expiredCount' => $expiredCount, 'offerno' => $offerno, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final, 'result_Annual' => $result_Annual]);

    }

    public function facultyOfPharmacy_subjective_create($offer_no)
    {
        $user = Auth::user();
        $offer_no = base64_decode($offer_no);
        $emp_id = auth()->user()->emp_id ?? '';
        $offer_no_by_info = DB::table('active_offerings')
            ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $offer_no)->first();
        // $offer_no= 13770;

        if ($user->faculty_id) {
            $get_topic_with_offer_no = DB::table('qb_fop_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_fop_course_with_topics.course_id')
                ->select(
                    'qb_fop_course_with_topics.course_code as topic_course_code',
                    'qb_fop_course_with_topics.topic_name',
                    'qb_fop_course_with_topics.id as topic_id',
                    'qb_fop_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_fop_course_with_topics.course_id', $offer_no_by_info->course_id)
                // ->where('qb_fop_course_with_topics.offer_type', $offer_no_by_info->offer_type)
                ->where('qb_fop_course_with_topics.project_id', $offer_no_by_info->project_id)->get();
        }

        $get_topics_with_offer_no_course = isset($get_topic_with_offer_no) ? $get_topic_with_offer_no : [];
        $offer_no_by_info = DB::table('active_offerings')
            ->leftjoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $offer_no)->first();

        $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')->where('program_id', $offer_no_by_info->program_id)->first();
        // $get_clo_plo_by_offer = DB::select(DB::raw('SELECT ROWIDTOCHAR(ROWID) AS row_id, t.* FROM "clo_plo_attainment" t WHERE "offer_no" = :offer_no'), [
        //     'offer_no' => $offer_no
        // ]);

        $get_clo_plo_by_offer = DB::table('course_outcomes')->where('course_id', $offer_no_by_info->course_id)->get();

        return view('qbank.questions.create_question_fop_subjective', ['offer_no_by_info' => base64_encode(json_encode($offer_no_by_info)), 'get_clo_plo_by_offer' => $get_clo_plo_by_offer, 'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y, 'get_topics_with_offer_no_course' => $get_topics_with_offer_no_course]);
    }

    public function facultyOfPharmacy_subjective_store(Request $request)
    {
        $user = Auth::user();
        $cloValue = $request->obe_implementation == 'Y' ? explode("|", $request->Q_CLO_COLUMN) : [];
        $offer_no_info = json_decode(base64_decode($request->by_info));
        // dd($offer_no_info);
        $currentYear = date("y");
        $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_info->course_id)->first();
        $input = $subject_name->course_code;
        $parts = explode("-", $input);

        if (count($parts) > 0) {
            $subject_short_name = $parts[0];
        } else {
            $subject_short_name = "";
        }

        $request->validate([
            'question' => 'required', // Question required
            'subjective_question_image_upload' => 'image|mimes:jpeg,png,jpg',
        ], [
            'question.required' => 'Please Question Required',
            'file.image' => 'Inavlid formate please use onle these jpeg,png,jpg formate '
        ]);

        if ($user->faculty_id == '4') {
            if (!$request->topic_name) {
                return redirect()->back()->withErrors('Please select topic.');
            }
        }

        $user_id = Auth::user()->emp_id;
        if ($request->hasFile("file")) {

            $imageName = date('YmdHis') . '.' . $request->file->extension();

            $request->file->move(public_path('qbank/fest_image_upload_subjective'), $imageName);

            $dataImageId = DB::table('qb_images_fop_subjectives')->insertGetId([
                'subjective_question_image_upload' => $imageName,
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now(),
            ]);
        }

        $question_code = '';
        $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_info->faculty_id)->first();


        $values = array(
            "user_id" => $user_id,
            "program_id" => $offer_no_info->program_id,
            "faculty_id" => $offer_no_info->faculty_id,
            "course_id" => $offer_no_info->course_id,
            "project_id" => $offer_no_info->project_id,
            "question_code" => $question_code,
            'question' => NotificationHelper::customNcrypto($request->question, $secret->faculty_no),
            // "sub_topic_name" => $request->sub_topic_name,
            // "book_reference" => $request->book_reference,
            "difficulty_index" => $request->difficulty_index,
            "coginitive_level" => $request->coginitive_level ?? null,
            // "importance" => $request->importance,
            'topic_name' => $request->topic_name ?? null,
            "status" => 'New',
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
            'q_clo_column' => $request->obe_implementation == 'Y' ? $cloValue[0] : null,
            'q_plo_column' => $request->obe_implementation == 'Y' ? $cloValue[1] : null,
            'q_marks' => $request->q_marks ?? null,
            'offer_no' => $offer_no_info->offer_no,
            'image_id' => isset($dataImageId) ? $dataImageId : null,
            'none_ob' => $request->obe_implementation == 'N' ? 'N' : 'Y',
            'fop_paper_type' => $request->paper_type ?? null,
            'q_type_term' => $request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : ''),
        );

        $data = DB::table('qb_questions_fop_subjectives')->insertGetId($values);

        $ques_code = $subject_short_name . ($request->Q_CLO_COLUMN) . $request->Q_PLO_COLUMN . $currentYear . $data . now();

        // image upload

        //Add Question Code
        DB::table('qb_questions_fop_subjectives')
            ->where('id', $data)
            ->update(['question_code' => $ques_code]);

        return redirect()->back()->with('success', 'Question Created Successfully');
    }

    public function facultyOfPharmacy_subjective_edit($id)
    {
        $id = isset($id) ? base64_decode($id) : null;

        // Fetch the question data with answer options
        $user = Auth::user();
        $data = DB::table('qb_questions_fop_subjectives')
            ->leftjoin('qb_images_fop_subjectives', 'qb_images_fop_subjectives.id', '=', 'qb_questions_fop_subjectives.image_id')
            ->where('qb_questions_fop_subjectives.id', '=', $id)
            ->select(
                'qb_questions_fop_subjectives.*',

                'qb_images_fop_subjectives.id as imageId',
                'qb_images_fop_subjectives.subjective_question_image_upload as imageName',
            )
            ->first();

        // If no data is found, redirect with an error message
        if (!$data) {
            return redirect()->back()->with('error', 'Question not found.');
        }

        // If the question is "Reverted", check if 24 hours have passed since edit_time
        if ($data->status == 'Reverted') {
            // Calculate time difference
            $editTime = Carbon::parse($data->edit_time);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours (86400 seconds) have passed
            if ($timeElapsed > 3600) {
                return redirect()->back()->with('error', 'You cannot edit this question after 24 hours.');
            }
        }

        if ($data->status == 'New') {
            // Calculate time difference
            $editTime = Carbon::parse($data->created_at);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours (86400 seconds) have passed
            if ($timeElapsed > 3600) {
                return redirect()->back()->with('error', 'You cannot edit this question after 24 hours.');
            }
        }

        $get_clo_plo_by_offer = DB::table('course_outcomes')->where('course_id', $data->course_id)->get();

        // Fetch additional offer information
        $offer_no_info = DB::table('active_offerings')
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $data->offer_no)
            ->first();

        if ($user->faculty_id) {
            $get_topic_with_offer_no = DB::table('qb_fop_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_fop_course_with_topics.course_id')
                ->select(
                    'qb_fop_course_with_topics.course_code as topic_course_code',
                    'qb_fop_course_with_topics.topic_name',
                    'qb_fop_course_with_topics.id as topic_id',
                    'qb_fop_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_fop_course_with_topics.course_id', $offer_no_info->course_id)
                // ->where('qb_fop_course_with_topics.offer_type', $offer_no_info->offer_type)
                ->where('qb_fop_course_with_topics.project_id', $offer_no_info->project_id)->get();
        }
        $get_topics_with_offer_no_course = isset($get_topic_with_offer_no) ? $get_topic_with_offer_no : [];
        $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')
            ->where('program_id', $data->program_id)->first();

        // Pass the necessary data to the view
        return view('qbank.questions.fest.edit_question_fop_subjective', [
            'data' => $data,
            'get_clo_plo_by_offer' => $get_clo_plo_by_offer,
            'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y,
            'get_topics_with_offer_no_course' => $get_topics_with_offer_no_course,
            'offer_no_by_info' => base64_encode(json_encode($offer_no_info)),
        ]);
    }

    public function facultyOfPharmacy_subjective_update(Request $request)
    {
        $user = Auth::user();
        $offer_no_info = json_decode(base64_decode($request->by_info));
        //  dd($offer_no_info );
        $cloValue = $request->obe_implementation == 'Y' ? explode("|", $request->Q_CLO_COLUMN) : [];

        $request->validate([
            'question' => 'required|string', // Question required
            'subjective_question_image_upload' => 'image|mimes:jpeg,png,jpg',
        ], [
            'question.required' => 'Question field required',
            'subjective_question_image_upload.image' => 'Invalid format, please use jpeg, png, or jpg.',
        ]);

        $id = isset($request->qId) ? base64_decode($request->qId) : null;
        $existingImageId = isset($request->q_image_data) ? base64_decode($request->q_image_data) : null;
        $user_id = Auth::user()->emp_id;

        if ($user->faculty_id == '4') {
            if (!$request->topic_name) {
                return redirect()->back()->withErrors('Please select topic.');
            }
        }

        // Handling image upload
        if ($request->hasFile("file")) {
            $imageName = date('YmdHis') . '.' . $request->file->extension();
            $request->file->move(public_path('qbank/fest_image_upload_subjective'), $imageName);

            // Update or insert image record
            $imageId = DB::table('qb_images_fop_subjectives')->insertGetId([
                'subjective_question_image_upload' => $imageName,
                "updated_at" => Carbon::now(),
            ]);
        } else {
            // If no new file is uploaded, retain the existing image ID
            $imageId = $existingImageId;  // Fetch $existingImageId based on question data
        }

        // Update question
        $question_code = '';  // You can modify this based on your logic
        $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_info->faculty_id)->first();

        $questionData = [
            "user_id" => $user_id,
            'question' => NotificationHelper::customNcrypto($request->question, $secret->faculty_no),
            "difficulty_index" => $request->difficulty_index,
            'q_clo_column' => $request->obe_implementation == 'Y' ? $cloValue[0] : null,
            'q_plo_column' => $request->obe_implementation == 'Y' ? $cloValue[1] : null,
            'topic_name' => $request->topic_name ?? null,
            'q_marks' => $request->q_marks ?? null,
            "updated_at" => Carbon::now(),
            "image_id" => isset($imageId) ? $imageId : null,
            'fop_paper_type' => $request->paper_type ?? null,
            'q_type_term' => $request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : ''),

        ];

        DB::table('qb_questions_fop_subjectives')
            ->where('id', $id)
            ->update($questionData);

        // Update answers

        return redirect()->back()->with('success', 'Question updated successfully.');
    }

    // =================delete fest question ======

    public function facultyOfPharmacyDeleteQuestion(Request $request)
    {
        // Fetch the question data with answer options
        $data = DB::table('qb_questions_fop_subjectives')->where('id', '=', $request->id)->first();

        // If no data is found
        if (!$data) {
            return response()->json(['error' => 'Question not found.'], 404);
        }

        // If the question is "Reverted", check if 24 hours have passed since edit_time
        if ($data->status == 'Reverted') {
            $editTime = Carbon::parse($data->edit_time);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours have passed
            if ($timeElapsed > 86400) {
                return response()->json(['error' => 'You cannot delete this question after 24 hours.'], 403);
            }
        }

        // If the question is "New"
        if ($data->status == 'New') {
            $editTime = Carbon::parse($data->created_at);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours have passed
            if ($timeElapsed > 86400) {
                return response()->json(['error' => 'You cannot delete this question after 24 hours.'], 403);
            }
        }

        // Use transaction to safely delete data
        DB::beginTransaction();

        try {
            // Delete the image
            DB::table('qb_images_fop_subjectives')->where('id', $data->image_id)->delete();

            // Delete the answers

            // Delete the question as the last step
            DB::table('qb_questions_fop_subjectives')->where('id', $request->id)->delete();

            // Commit the transaction if all queries are successful
            DB::commit();

            return response()->json(['success' => 'Question deleted successfully.'], 200);
        } catch (\Exception $e) {
            // Rollback if any error occurs
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete the question. Please try again.'], 500);
        }
    }

    public function facultyOfPharmacyDeleteMultipleQuestion(Request $request)
    {
        // Fetch the IDs from the request
        $ids = $request->input('ids');
        // dd( $ids);
        // Fetch the question data with answer options
        $data = DB::table('qb_questions_fop_subjectives')->whereIn('id', $ids)->get();

        // If no data is found
        if ($data->isEmpty()) {
            return response()->json(['error' => 'Questions not found.'], 404);
        }

        // Use transaction to safely delete data
        DB::beginTransaction();

        try {
            foreach ($data as $item) {
                // If the question is "Reverted", check if 24 hours have passed since edit_time
                if ($item->status == 'Reverted') {
                    $editTime = Carbon::parse($item->edit_time);
                    $currentTime = Carbon::now();
                    $timeElapsed = $currentTime->diffInSeconds($editTime);

                    // Check if more than 24 hours have passed
                    if ($timeElapsed > 86400) {
                        return response()->json(['error' => "You cannot delete question ID {$item->id} after 24 hours."], 403);
                    }
                }

                // If the question is "New"
                if ($item->status == 'New') {
                    $editTime = Carbon::parse($item->created_at);
                    $currentTime = Carbon::now();
                    $timeElapsed = $currentTime->diffInSeconds($editTime);

                    // Check if more than 24 hours have passed
                    if ($timeElapsed > 86400) {
                        return response()->json(['error' => "You cannot delete question ID {$item->id} after 24 hours."], 403);
                    }
                }

                // Delete the image associated with the question
                DB::table('qb_images_fop_subjectives')->where('id', $item->image_id)->delete();

                // Delete the answers associated with the question
            }

            // Delete the questions as the last step
            DB::table('qb_questions_fop_subjectives')->whereIn('id', $ids)->delete();

            // Commit the transaction if all queries are successful
            DB::commit();

            return response()->json(['success' => 'Questions deleted successfully.'], 200);
        } catch (\Exception $e) {
            // Rollback if any error occurs
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete the questions. Please try again.'], 500);
        }
    }

    // import subjective start
    public function importQuestionsSubjective($offer_no)
    {
        $offer_no = base64_decode($offer_no) ?? '';
        $emp_id = auth()->user()->emp_id ?? '';


        // Fetch offer details
        $offer_no_by_info = DB::table('active_offerings')
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('active_offerings.offer_no', $offer_no)->first();

        $user = Auth::user();
        // $offer_no= 13770;

        $isExceptionUser = QbExceptionEmp::where('emp_id', auth()->id())
            ->where('status', 1)
            ->exists();

        if ($offer_no_by_info->faculty_id != 4 || $isExceptionUser) {
            return view('qbank.questions.fest.import_question_fop_subjective', ['offer_no' => $offer_no]);
        } else {
            return view('acl_old_new.access_denied');
        }
    }

    public function importQuestionsPostSubjective(Request $request)
    {

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $offer_no = base64_decode($request->by_info) ?? '';

        // dd($offer_no);
        $emp_id = auth()->user()->emp_id ?? '';


        // Fetch offer details
        $offer_no_by_info = DB::table('active_offerings')
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('active_offerings.offer_no', $offer_no)->first();

        $user = Auth::user();
        // $offer_no= 13770;

        $isExceptionUser = QbExceptionEmp::where('emp_id', auth()->id())
            ->where('status', 1)
            ->exists();

        if ($offer_no_by_info->faculty_id != 4 || $isExceptionUser) {
            $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')
                ->where('program_id', $offer_no_by_info->program_id)->first();

            $file = $request->file('file');
            $errors = []; // Initialize an array to collect errors

            if ($file) {
                $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
                $data = Excel::toArray([], $filePath);

                try {
                    DB::beginTransaction(); // Start transaction

                    for ($i = 1; $i < count($data[0]); $i++) {
                        // Data validation checks
                        $question = trim($data[0][$i][0]);
                        $cognitiveLevel = trim($data[0][$i][1]) ?? null;
                        $importance = trim($data[0][$i][2]) ?? null;
                        $difficultyIndex = trim($data[0][$i][3]) ?? null;
                        $qMarks = $data[0][$i][4];

                        if (!is_numeric($qMarks) && empty($qMarks)) {
                            $errors[] = "Row " . ($i + 1) . ": Q_MARKS is not a valid number or required";
                            continue; // Skip this iteration if there's an error
                        }
                        if (empty($difficultyIndex)) {
                            $errors[] = "Row " . ($i + 1) . ": Missing required difficultyIndex fields.";
                            continue; // Skip this iteration if there's an error
                        }
                        if (empty($question)) {
                            $errors[] = "Row " . ($i + 1) . ": Missing required question fields.";
                            continue; // Skip this iteration if there's an error
                        }

                        // Prepare values for insertion
                        $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_by_info->faculty_id)->first();
                        $values = [
                            'question' => NotificationHelper::customNcrypto($question, $secret->faculty_no),
                            'coginitive_level' => $cognitiveLevel,
                            'user_id' => Auth::user()->emp_id,
                            'program_id' => $offer_no_by_info->program_id,
                            'faculty_id' => $offer_no_by_info->faculty_id,
                            'course_id' => $offer_no_by_info->course_id,
                            'project_id' => $offer_no_by_info->project_id,
                            'importance' => $importance,
                            'difficulty_index' => $difficultyIndex,
                            'status' => 'New',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'q_marks' => $qMarks ?? null,
                            'offer_no' => $offer_no_by_info->offer_no,
                            'none_ob' => $program_by_ob_implement_n_or_y->obe_implementation == 'N' ? 'N' : 'Y',
                        ];

                        // Insert question and handle question code
                        $lastId = DB::table('qb_questions_fop_subjectives')->insertGetId($values);

                        $subject_name = DB::table('courses')->where('course_id', '=', $offer_no_by_info->course_id)->first();
                        $input = $subject_name->course_code;
                        $parts = explode("-", $input);
                        $subject_short_name = count($parts) > 0 ? $parts[0] : "";

                        // Generate question code
                        $currentYear = date("y");
                        $ques_code = $subject_short_name . $program_by_ob_implement_n_or_y->obe_implementation . 'IMP' . $currentYear . now();

                        DB::table('qb_questions_fop_subjectives')->where('id', $lastId)->update(['question_code' => $ques_code]);

                        // Determine answer statuses
                    }

                    if (!empty($errors)) {
                        throw new \Exception('Errors occurred during import.');
                    }

                    DB::commit(); // Commit transaction if all operations succeed
                } catch (\Exception $e) {
                    DB::rollBack(); // Rollback all changes if an error occurs
                    $errors[] = "Transaction failed: " . $e->getMessage();
                }
            }

            // Redirect back with errors or success message
            if (!empty($errors)) {
                return redirect()->back()->withErrors($errors);
            } else {
                return redirect()->back()->with('success', 'Questions created successfully.');
            }
        } else {
            return view('acl_old_new.access_denied');
        }
    }
    // import subjective end


    // =========================   subjective paper end ====================

    public function editFest($id)
    {
        $id = isset($id) ? base64_decode($id) : null;

        // Fetch the question data with answer options
        $user = Auth::user();
        $data = DB::table('qb_questions_fest')
            ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
            ->leftjoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
            ->where('qb_questions_fest.id', '=', $id)
            ->select(
                'qb_questions_fest.*',
                'qb_answers_fest.id as ans_id',
                'qb_answers_fest.q_id',
                'qb_answers_fest.opt1',
                'qb_answers_fest.opt1_status',
                'qb_answers_fest.opt2',
                'qb_answers_fest.opt2_status',
                'qb_answers_fest.opt3',
                'qb_answers_fest.opt3_status',
                'qb_answers_fest.opt4',
                'qb_answers_fest.opt4_status',
                'qb_answers_fest.opt5',
                'qb_answers_fest.opt5_status',
                'qb_images_fest.id as imageId',
                'qb_images_fest.question_image_upload as imageName',
            )
            ->first();
        if ($data->faculty_id == '4') {
            return view('acl_old_new.access_denied');
        }
        // If no data is found, redirect with an error message
        if (!$data) {
            return redirect()->back()->with('error', 'Question not found.');
        }

        // If the question is "Reverted", check if 24 hours have passed since edit_time
        if ($data->status == 'Reverted') {
            // Calculate time difference
            $editTime = Carbon::parse($data->edit_time);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours (86400 seconds) have passed
            if ($timeElapsed > 600) {
                return redirect()->back()->with('error', 'You cannot edit this question after 24 hours.');
            }
        }

        if ($data->status == 'New') {
            // Calculate time difference
            $editTime = Carbon::parse($data->created_at);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours (86400 seconds) have passed
            if ($timeElapsed > 600) {
                return redirect()->back()->with('error', 'You cannot edit this question after 24 hours.');
            }
        }

        $get_clo_plo_by_offer = DB::table('course_outcomes')->where('course_id', $data->course_id)->get();

        // Fetch additional offer information
        $offer_no_info = DB::table('active_offerings')
            ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
            ->where('offer_no', $data->offer_no)
            ->first();

        if ($user->faculty_id) {
            $get_topic_with_offer_no = DB::table('qb_fop_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_fop_course_with_topics.course_id')
                ->select(
                    'qb_fop_course_with_topics.course_code as topic_course_code',
                    'qb_fop_course_with_topics.topic_name',
                    'qb_fop_course_with_topics.id as topic_id',
                    'qb_fop_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_fop_course_with_topics.course_id', $offer_no_info->course_id)
                // ->where('qb_fop_course_with_topics.offer_type', $offer_no_info->offer_type)
                ->where('qb_fop_course_with_topics.project_id', $offer_no_info->project_id)->get();
            $get_dental_topic_with_offer_no = DB::table('qb_dental_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_dental_course_with_topics.course_id')
                ->select(
                    'qb_dental_course_with_topics.course_code as topic_course_code',
                    'qb_dental_course_with_topics.topic_name',
                    'qb_dental_course_with_topics.id as topic_id',
                    'qb_dental_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->where('qb_dental_course_with_topics.course_id', $offer_no_info->course_id)
                ->where('qb_dental_course_with_topics.offer_type', $offer_no_info->offer_type)
                ->where('qb_dental_course_with_topics.program_id', $offer_no_info->program_id)
                ->where('qb_dental_course_with_topics.project_id', $offer_no_info->project_id)->get();
        }
        $get_topics_with_offer_no_course = isset($get_topic_with_offer_no) ? $get_topic_with_offer_no : [];
        $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')
            ->where('program_id', $data->program_id)->first();

        // Pass the necessary data to the view
        return view('qbank.questions.fest.edit_question_fest', [
            'data' => $data,
            'get_clo_plo_by_offer' => $get_clo_plo_by_offer,
            'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y,
            'get_topics_with_offer_no_course' => $get_topics_with_offer_no_course,
            'get_dental_topic_with_offer_no' => $get_dental_topic_with_offer_no,
            'offer_no_by_info' => base64_encode(json_encode($offer_no_info)),
        ]);
    }

    public function updateFest(Request $request)
    {
        $user = Auth::user();
        $offer_no_info = json_decode(base64_decode($request->by_info));


        $cloValue = $request->obe_implementation == 'Y' ? explode("|", $request->Q_CLO_COLUMN) : [];

        $request->validate([
            'question' => 'required|string',        // Question required
            'opt1' => 'required|string',            // Option 1 (Answer 1) required
            'opt2' => 'required|string',            // Option 2 (Answer 2) required
            // Option 5 is optional
            'opt_status' => 'required|in:1,2,3,4,5', // Radio button required, must be one of the valid options
            'question_image_upload' => 'image|mimes:jpeg,png,jpg',
        ], [
            'opt1.required' => 'Answer 1 is required.',
            'opt2.required' => 'Answer 2 is required.',

            'opt_status.required' => 'Please select at least one option.',
            'opt_status.in' => 'Please select a valid option.',
            'question_image_upload.image' => 'Invalid format, please use jpeg, png, or jpg.',
        ]);

        $id = isset($request->qId) ? base64_decode($request->qId) : null;
        $existingImageId = isset($request->q_image_data) ? base64_decode($request->q_image_data) : null;
        $opt_status = $request->input('opt_status');
        $user_id = Auth::user()->emp_id;
        if (!$opt_status) {
            return redirect()->back()->withErrors('Please select at least one option.');
        }
        if ($user->faculty_id == '4') {
            if (!$request->topic_name) {
                return redirect()->back()->withErrors('Please select topic.');
            }
        }

        // Handling image upload
        if ($request->hasFile("file")) {
            $imageName = date('YmdHis') . '.' . $request->file->extension();
            $request->file->move(public_path('  '), $imageName);

            // Update or insert image record
            $imageId = DB::table('qb_images_fest')->insertGetId([
                'question_image_upload' => $imageName,
                "updated_at" => Carbon::now(),
            ]);
        } else {
            // If no new file is uploaded, retain the existing image ID
            $imageId = $existingImageId;  // Fetch $existingImageId based on question data
        }

        // Update question
        $question_code = '';  // You can modify this based on your logic


        $secret = DB::table('safaculty_eds')->where('faculty_id', $offer_no_info->faculty_id)->first();

        $questionData = [
            "user_id" => $user_id,
            // "question" => $request->question,
            "question" => NotificationHelper::customNcrypto($request->question, $secret->faculty_no),
            "updated_at" => Carbon::now(),
            "sub_topic_name" => $request->sub_topic_name ?? null,
            "book_reference" => $request->book_reference ?? null,
            "difficulty_index" => $request->difficulty_index,
            "coginitive_level" => $request->coginitive_level ?? null,
            "importance" => $request->importance ?? null,
            'topic_name' => $request->topic_name ?? null,
            'q_marks' => $offer_no_info->program_id == '15' ? 1 : ($request->q_marks ?? null),
            "image_id" => isset($imageId) ? $imageId : null,
            'fop_paper_type' => $request->paper_type ?? null,
            // 'q_type_term' => $request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : ''),
            // 'q_type_term' =>  $offer_no_info->faculty_id != '1' ? ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')) : 'FINAL TERM',
            'q_type_term' => $offer_no_info->program_id == '15' ? 'ANNUAL' : ($request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : '')),
        ];

        DB::table('qb_questions_fest')
            ->where('id', $id)
            ->update($questionData);

        // Update answers
        $answersData = [
            'opt1' => $request->opt1,
            'opt1_status' => $request->opt_status == 1 ? 1 : 0,
            'opt2' => $request->opt2,
            'opt2_status' => $request->opt_status == 2 ? 1 : 0,
            'opt3' => $request->opt3,
            'opt3_status' => $request->opt_status == 3 ? 1 : 0,
            'opt4' => $request->opt4,
            'opt4_status' => $request->opt_status == 4 ? 1 : 0,
            'opt5' => $request->opt5,
            'opt5_status' => $request->opt_status == 5 ? 1 : 0,
        ];

        DB::table('qb_answers_fest')
            ->where('q_id', $id)
            ->update($answersData);

        return redirect()->back()->with('success', 'Question updated successfully.');
    }

    // =================delete fest question ======

    public function deleteFestQuestion(Request $request)
    {
        // Fetch the question data with answer options
        $data = DB::table('qb_questions_fest')->where('id', '=', $request->id)->first();

        // If no data is found
        if (!$data) {
            return response()->json(['error' => 'Question not found.'], 404);
        }

        // If the question is "Reverted", check if 24 hours have passed since edit_time
        if ($data->status == 'Reverted') {
            $editTime = Carbon::parse($data->edit_time);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours have passed
            if ($timeElapsed > 600) {
                return response()->json(['error' => 'You cannot delete this question after 24 hours.'], 403);
            }
        }

        // If the question is "New"
        if ($data->status == 'New') {
            $editTime = Carbon::parse($data->created_at);
            $currentTime = Carbon::now();
            $timeElapsed = $currentTime->diffInSeconds($editTime);

            // Check if more than 24 hours have passed
            if ($timeElapsed > 600) {
                return response()->json(['error' => 'You cannot delete this question after 24 hours.'], 403);
            }
        }

        // Use transaction to safely delete data
        DB::beginTransaction();

        try {
            // Delete the image
            DB::table('qb_images_fest')->where('id', $data->image_id)->delete();

            // Delete the answers
            DB::table('qb_answers_fest')->where('q_id', $data->id)->delete();

            // Delete the question as the last step
            DB::table('qb_questions_fest')->where('id', $request->id)->delete();

            // Commit the transaction if all queries are successful
            DB::commit();

            return response()->json(['success' => 'Question deleted successfully.'], 200);
        } catch (\Exception $e) {
            // Rollback if any error occurs
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete the question. Please try again.'], 500);
        }
    }

    public function deleteMultipleFestQuestion(Request $request)
    {
        // Fetch the IDs from the request
        $ids = $request->input('ids');

        // Fetch the question data with answer options
        $data = DB::table('qb_questions_fest')->whereIn('id', $ids)->get();

        // If no data is found
        if ($data->isEmpty()) {
            return response()->json(['error' => 'Questions not found.'], 404);
        }

        // Use transaction to safely delete data
        DB::beginTransaction();

        try {
            foreach ($data as $item) {
                // If the question is "Reverted", check if 24 hours have passed since edit_time
                if ($item->status == 'Reverted') {
                    $editTime = Carbon::parse($item->edit_time);
                    $currentTime = Carbon::now();
                    $timeElapsed = $currentTime->diffInSeconds($editTime);

                    // Check if more than 24 hours have passed
                    if ($timeElapsed > 86400) {
                        return response()->json(['error' => "You cannot delete question ID {$item->id} after 24 hours."], 403);
                    }
                }

                // If the question is "New"
                if ($item->status == 'New') {
                    $editTime = Carbon::parse($item->created_at);
                    $currentTime = Carbon::now();
                    $timeElapsed = $currentTime->diffInSeconds($editTime);

                    // Check if more than 24 hours have passed
                    if ($timeElapsed > 86400) {
                        return response()->json(['error' => "You cannot delete question ID {$item->id} after 24 hours."], 403);
                    }
                }

                // Delete the image associated with the question
                DB::table('qb_images_fest')->where('id', $item->image_id)->delete();

                // Delete the answers associated with the question
                DB::table('qb_answers_fest')->where('q_id', $item->id)->delete();
            }

            // Delete the questions as the last step
            DB::table('qb_questions_fest')->whereIn('id', $ids)->delete();

            // Commit the transaction if all queries are successful
            DB::commit();

            return response()->json(['success' => 'Questions deleted successfully.'], 200);
        } catch (\Exception $e) {
            // Rollback if any error occurs
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete the questions. Please try again.'], 500);
        }
    }

    // question count by teacher

    function qbQuestionCountByOfferNoAndTeacher(Request $request)
    {
        $faculty_id = Auth::user()->faculty_id;

        $offerType = $request->offer_type == 'all' ? null : $request->offer_type;

        $offerTypeGet = DB::table('offer_types')
            ->orderBy('year', 'asc')
            ->get(); // Use 'get()' instead of 'all()' to fetch the results.

        $results_questions_count = DB::table('qb_questions_fest as q')
            // ->join('all_offerings as o', 'q.offer_no', '=', 'o.offer_no')
            ->leftJoin('all_offerings as o', DB::raw('CAST(o.offer_no AS VARCHAR(255))'), '=', 'q.offer_no')
            ->leftJoin('employees as e', 'q.user_id', '=', 'e.emp_id')
            ->select('q.USER_ID', 'e.emp_name', DB::raw('COUNT(*) as total_rows'))
            ->where('q.faculty_id', $faculty_id)
            ->groupBy('e.emp_name', 'q.USER_ID');

        // Check if offerType is provided
        if ($offerType) {
            $results_questions_count = $results_questions_count->where('o.offer_type', $offerType);
        }

        // Execute the query and get results_questions_count
        $results_questions_count = $results_questions_count->orderBy('total_rows', 'desc')->get();

        return view('qbank.questions.fest.qb-Question-Count-ByOfferNo-And-Teacher', ['offerTypeGet' => $offerTypeGet, 'results_questions_count' => $results_questions_count]);
    }


    // fop paper create start

    function facultyOfPharmacyPaperList($offer_no)
    {
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;

        if ($switch_On_Or_Off) {
            $offer_no = base64_decode($offer_no);
            // dd($offer_no);
            // $getOffer_no_with_info = DB::table('qb_fest_paper')
            //     ->select(
            //         'qb_fest_paper.id',
            //         'qb_fest_paper.user_id',
            //         'qb_fest_paper.program_id',
            //         'qb_fest_paper.faculty_id',
            //         'qb_fest_paper.course_id',
            //         'qb_fest_paper.clo',
            //         'qb_fest_paper.offer_no',
            //         'qb_fest_paper.offer_type',
            //         'qb_fest_paper.status',
            //         'qb_fest_paper.updated_by',
            //         'qb_fest_paper.topic_name',
            //         'qb_fest_paper.book_reference',
            //         'qb_fest_paper.total_question',
            //         'qb_fest_paper.clo_per_question_count',
            //         'qb_fest_paper.clo_per_question_marks',
            //         'qb_fest_paper.total_marks',
            //         'qb_fest_paper.created_at',
            //         'qb_fest_paper.updated_at',
            //         'qb_fest_paper.number_of_questions',
            //         'qb_fest_paper.paper_time',
            //         'qb_fest_paper.per_question_marks',
            //         'qb_fest_paper.paper_term',
            //         'qb_fest_paper.paper_count',
            //         'qb_fest_paper.q_view_status',
            //         'programs.program_short_name as programs_program_short_name',
            //         'courses.course_id as courses_course_id',
            //         'courses.course_code as courses_course_code',
            //         'courses.course_title as courses_course_title',
            //         'faculties.faculty_short_name as faculties_faculty_short_name',
            //         'active_offerings.offer_type as active_offerings_offer_type',
            //     )
            //     ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
            //     ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
            //     ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
            //     ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
            //     ->where('qb_fest_paper.faculty_id', 4)
            //     ->where('qb_fest_paper.offer_no', $offer_no)
            //     ->groupBy(
            //         'qb_fest_paper.id',
            //         'qb_fest_paper.user_id',
            //         'qb_fest_paper.program_id',
            //         'qb_fest_paper.faculty_id',
            //         'qb_fest_paper.course_id',
            //         'qb_fest_paper.clo',
            //         'qb_fest_paper.offer_no',
            //         'qb_fest_paper.offer_type',
            //         'qb_fest_paper.status',
            //         'qb_fest_paper.updated_by',
            //         'qb_fest_paper.topic_name',
            //         'qb_fest_paper.book_reference',
            //         'qb_fest_paper.total_question',
            //         'qb_fest_paper.clo_per_question_count',
            //         'qb_fest_paper.clo_per_question_marks',
            //         'qb_fest_paper.total_marks',
            //         'qb_fest_paper.created_at',
            //         'qb_fest_paper.updated_at',
            //         'qb_fest_paper.number_of_questions',
            //         'qb_fest_paper.paper_time',
            //         'qb_fest_paper.per_question_marks',
            //         'qb_fest_paper.paper_term',
            //         'qb_fest_paper.paper_count',
            //         'qb_fest_paper.q_view_status'
            //     ) // Grouping by offer_no to ensure proper grouping for aggregation
            //     ->get();

            $getOffer_no_with_info = DB::table('qb_fest_paper')
                ->select(
                    'qb_fest_paper.id',
                    'qb_fest_paper.user_id',
                    'qb_fest_paper.program_id',
                    'qb_fest_paper.faculty_id',
                    'qb_fest_paper.course_id',
                    'qb_fest_paper.clo',
                    'qb_fest_paper.offer_no',
                    'qb_fest_paper.offer_type',
                    'qb_fest_paper.status',
                    'qb_fest_paper.updated_by',
                    'qb_fest_paper.topic_name',
                    'qb_fest_paper.book_reference',
                    'qb_fest_paper.total_question',
                    'qb_fest_paper.clo_per_question_count',
                    'qb_fest_paper.clo_per_question_marks',
                    'qb_fest_paper.total_marks',
                    'qb_fest_paper.created_at',
                    'qb_fest_paper.updated_at',
                    'qb_fest_paper.number_of_questions',
                    'qb_fest_paper.paper_time',
                    'qb_fest_paper.per_question_marks',
                    'qb_fest_paper.paper_term',
                    'qb_fest_paper.paper_count',
                    'qb_fest_paper.q_view_status',
                    DB::raw("LISTAGG(programs.program_short_name, ', ') WITHIN GROUP (ORDER BY programs.program_short_name) as programs_program_short_name"),
                    DB::raw("LISTAGG(courses.course_code, ', ') WITHIN GROUP (ORDER BY courses.course_code) as courses_course_code"),
                    DB::raw("LISTAGG(courses.course_title, ', ') WITHIN GROUP (ORDER BY courses.course_title) as courses_course_title"),
                    DB::raw("LISTAGG(faculties.faculty_short_name, ', ') WITHIN GROUP (ORDER BY faculties.faculty_short_name) as faculties_faculty_short_name"),
                    DB::raw("LISTAGG(active_offerings.offer_type, ', ') WITHIN GROUP (ORDER BY active_offerings.offer_type) as active_offerings_offer_type")
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT program_short_name, program_id FROM programs) programs'),
                    'programs.program_id',
                    '=',
                    'qb_fest_paper.program_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT course_code, course_id, course_title FROM courses) courses'),
                    'courses.course_id',
                    '=',
                    'qb_fest_paper.course_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT faculty_short_name, faculty_id FROM faculties) faculties'),
                    'faculties.faculty_id',
                    '=',
                    'qb_fest_paper.faculty_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT offer_type, course_id FROM active_offerings) active_offerings'),
                    'active_offerings.course_id',
                    '=',
                    'qb_fest_paper.course_id'
                )
                ->where('qb_fest_paper.faculty_id', 4)
                ->where('qb_fest_paper.offer_no', $offer_no)
                ->groupBy(
                    'qb_fest_paper.id',
                    'qb_fest_paper.user_id',
                    'qb_fest_paper.program_id',
                    'qb_fest_paper.faculty_id',
                    'qb_fest_paper.course_id',
                    'qb_fest_paper.clo',
                    'qb_fest_paper.offer_no',
                    'qb_fest_paper.offer_type',
                    'qb_fest_paper.status',
                    'qb_fest_paper.updated_by',
                    'qb_fest_paper.topic_name',
                    'qb_fest_paper.book_reference',
                    'qb_fest_paper.total_question',
                    'qb_fest_paper.clo_per_question_count',
                    'qb_fest_paper.clo_per_question_marks',
                    'qb_fest_paper.total_marks',
                    'qb_fest_paper.created_at',
                    'qb_fest_paper.updated_at',
                    'qb_fest_paper.number_of_questions',
                    'qb_fest_paper.paper_time',
                    'qb_fest_paper.per_question_marks',
                    'qb_fest_paper.paper_term',
                    'qb_fest_paper.paper_count',
                    'qb_fest_paper.q_view_status'
                ) // Grouping by offer_no to ensure proper grouping for aggregation
                ->get();
            $emp_id = auth()->user()->emp_id ?? '';

            $pluck_topicIds = DB::table('qb_questions_fest')->where(['user_id' => $emp_id, 'offer_no' => $offer_no])->groupBy('topic_name')->pluck('topic_name');

            return view('qbank.papers.paper-fest.papers_list_fop', ['getOffer_no_with_info' => $getOffer_no_with_info, 'offer_no' => $offer_no, 'topics' => $pluck_topicIds]);
        } else {
            return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }

    function facultyOfPharmacyPaperCreate($offer_no)
    {
        $offer_no = base64_decode($offer_no);
        $result_mid = DB::table('qb_questions_fest')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('qb_questions_fest')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'FINAL TERM')
            ->first();

        $result_CLO_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();
        $result_CLO_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();
        $result_topic_name_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $paperCount = DB::table('qb_fest_paper')->where('qb_fest_paper.offer_no', $offer_no)->count();
        $emp_id = auth()->user()->emp_id ?? '';
        $activeOffering_info = DB::table('active_offerings')->where(['emp_id' => $emp_id, 'offer_no' => $offer_no])->first();

        $pluck_topicIds = DB::table('qb_questions_fest')->where(['course_id' => $activeOffering_info->course_id])->groupBy('topic_name')->pluck('topic_name');

        if ($paperCount > 1) {

            return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again! ');
        } else if (count($pluck_topicIds) < 0) {

            return redirect()->back()->with('success', 'You dont have select any topic in Q-bank! ');
        } else {

            $get_topics = DB::table('qb_fop_course_with_topics')->whereIn('id', $pluck_topicIds)->get();

            return view('qbank.papers.paper-fest.create_paper_fop', ['offer_no' => $offer_no, 'activeOffering_info' => $activeOffering_info, 'get_topics' => $get_topics, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final]);
        }
    }

    function facultyOfPharmacyPaperCreatePost(Request $request)
    {

        // dd($request->all());
        DB::beginTransaction();
        try {
            $offer_nodecode = base64_decode($request->offer_no) ?? '';
            $termTypeMap = [
                "mid_Term" => "MID TERM",
                "final_term" => "FINAL TERM"
            ];

            // Fetch 'term_type' from request
            $termTypeArray = $request->input('term_type', []); // Input array from request

            // Convert term_type values using mapping array
            $convertedTerms = array_map(function ($term) use ($termTypeMap) {
                return $termTypeMap[$term] ?? $term; // Use mapping, or keep original if no match
            }, $termTypeArray);
            // dd($convertedTerms);
            $inputQuestionCount = array_sum($request->number_question);

            // ====================================================================================

            $topicIds = $request->topicIds;
            $numberQuestions = $request->number_question;
            $topicNames = $request->topic_name;

            $get_course_id_by_offer_no = DB::table('active_offerings')
                ->where('active_offerings.offer_no', $offer_nodecode)
                ->first();
            // Step 1: Get all counts in a single query (grouped by topic_id)
            $questionCounts = DB::table('qb_questions_fest')
                ->select('topic_name', DB::raw('COUNT(*) as total'))
                ->where('faculty_id', $get_course_id_by_offer_no->faculty_id)
                ->where('course_id', $get_course_id_by_offer_no->course_id)
                ->whereIn('q_type_term', $convertedTerms)
                ->where('status', 'Approved')
                ->whereIn('topic_name', $topicIds)
                ->groupBy('topic_name')
                ->pluck('total', 'topic_name'); // gives [topic_id => total_count]

            // Step 2: Check each topic using in-memory data
            foreach ($topicIds as $index => $topicId) {
                $userInputCount = (int)$numberQuestions[$index];

                if ($userInputCount === 0) continue;

                $requiredCount = round($userInputCount * 2.5);
                $availableCount = $questionCounts[$topicId] ?? 0;

                if ($availableCount < $requiredCount) {
                    return response()->json([
                        'error' => "<div class='alert alert-danger'>
                <b>Attention:</b> You requested <b>{$userInputCount}</b> questions for topic <b>{$topicNames[$index]}</b>,
                but at least <b>{$requiredCount}</b> questions are required in the Question Bank.
            </div>"
                    ], 422);
                }
            }



            // ==========================================================================================

            // $get_course_id_by_offer_no = DB::table('active_offerings')
            //     ->where('active_offerings.offer_no', $offer_nodecode)
            //     ->first();
            // $numberofQuestionCount = DB::table('qb_questions_fest')
            //     // ->where('program_id', $get_course_id_by_offer_no->program_id)
            //     ->where('faculty_id', $get_course_id_by_offer_no->faculty_id)
            //     ->where('course_id', $get_course_id_by_offer_no->course_id)
            //     ->whereIn('q_type_term', $convertedTerms)
            //     ->where('status', 'Approved')
            //     ->count();
            // $countQuestionTrue = ($inputQuestionCount * 2.5 < $numberofQuestionCount) ? true : false;

            // if (!$countQuestionTrue) {
            //     $requiredQuestions = round($inputQuestionCount * 2.5 + 1); // Minimum required

            //     return response()->json([


            //         'error' => "<div style='color: red;' class='alert alert-danger'><b>Attention:</b> You entered $inputQuestionCount questions, but you need at least $requiredQuestions questions, which is two and a half times (2.5) your input, in the Q-Bank for this Course.</div>",



            //     ], 422);
            // } else {




            // sdd
            $paperCount = DB::table('qb_fest_paper')->where('offer_no', $offer_nodecode)->count();

            if ($paperCount > 1) {
                return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again!');
            }

            $selectedTerm = $request->selectedTerm == 'final' ? 'FINAL TERM' : ($request->selectedTerm == 'mid' ? 'MID TERM' : null);

            // dd(  $selectedTerm);
            $checkPaperExist = DB::table('qb_fest_paper')
                ->where('offer_no', $offer_nodecode)
                ->where('PAPER_TERM', $selectedTerm)
                ->where('paper_count', 1)
                ->exists();

            if ($checkPaperExist) {
                return response()->json([
                    'error' => "You have already set up the " . $selectedTerm . " paper. You cannot set it up again!!!!",
                ], 422);
            } else {

                // Fetch offer_no info
                $offer_no_info = DB::table('active_offerings')
                    ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                    ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                    ->where('active_offerings.offer_no', $offer_nodecode)
                    ->first();

                // Insert into qb_fest_paper and get the ID
                $qb_fest_paper_id = DB::table('qb_fest_paper')->insertGetId([
                    'user_id' => Auth::user()->emp_id,
                    'program_id' => $offer_no_info->program_id,
                    'faculty_id' => $offer_no_info->faculty_id,
                    'course_id' => $offer_no_info->course_id,
                    'offer_no' => $offer_no_info->offer_no,
                    'offer_type' => $offer_no_info->offer_type,
                    'total_marks' => $request->total_marks,
                    'paper_time' => $request->paper_time,
                    'total_question' => $request->overAllQuestions,
                    'paper_term' => $convertedTerms[0],
                    'per_question_marks' => $request->marks_per_question,
                    'paper_count' => 1,
                    'paper_term' => $selectedTerm,
                    'paper_term_q' => json_encode($convertedTerms),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // Insert into qb_fest_paper_details and get the ID
                $fest_paper_detail_id = DB::table('qb_fest_paper_details')->insertGetId([
                    'fop_topic_ids' => json_encode($request->topicIds),
                    'qb_fest_paper_id' => $qb_fest_paper_id,
                    'fop_topic_wise_number_of_questions' => json_encode($request->number_question),
                    'topic_name' => json_encode($request->topic_name),
                    'offer_no' => $offer_no_info->offer_no,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // Gather questions from specified topics
                $topicsIds_convert_Array = $request->topicIds;
                $number_question_convert_Array = $request->number_question;

                $selectedQuestions = collect(); // Initialize an empty collection to store selected questions

                // Total required questions
                $totalRequiredQuestions = array_sum($number_question_convert_Array);
                $totalQuestionsCollected = 0;

                foreach ($topicsIds_convert_Array as $index => $topicId) {
                    $numQuestions = $number_question_convert_Array[$index] ?? 0;

                    // Skip the loop if numQuestions is 0
                    if ($numQuestions <= 0) {
                        continue;
                    }

                    // Fetch primary questions for the current topic
                    $questions = DB::table('qb_questions_fest')
                        ->where('topic_name', $topicId)
                        ->where('course_id', $offer_no_info->course_id)
                        ->whereIn('q_type_term', $convertedTerms)

                        ->where('status', 'Approved')
                        ->inRandomOrder()
                        ->limit($numQuestions)
                        ->get();

                    $totalQuestionsCollected += $questions->count();

                    // Merge the questions with the main collection
                    $selectedQuestions = $selectedQuestions->merge($questions);

                    // If we have collected enough questions, stop the loop
                    if ($totalQuestionsCollected >= $totalRequiredQuestions) {
                        break;
                    }
                }

                // Handle shortfall by picking from any available topics
                $remainingQuestions = $totalRequiredQuestions - $selectedQuestions->count();

                if ($remainingQuestions > 0) {
                    // Fetch extra questions from all topics
                    $extraQuestions = DB::table('qb_questions_fest')
                        ->where('course_id', $offer_no_info->course_id)
                        ->whereNotIn('id', $selectedQuestions->pluck('id')) // Exclude already selected questions
                        ->whereIn('q_type_term', $convertedTerms)
                        ->where('status', 'Approved')

                        ->inRandomOrder()
                        ->limit($remainingQuestions)
                        ->get();

                    // Merge the extra questions with the main collection
                    $selectedQuestions = $selectedQuestions->merge($extraQuestions);
                }

                // Insert selected questions into qb_paper_questions_fest
                $insertData = [];
                foreach ($selectedQuestions as $question) {
                    $insertData[] = [
                        'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                        'qb_fest_paper_id' => $qb_fest_paper_id,
                        'qb_questions_fest_id' => $question->id,
                        'program_id' => $question->program_id,
                        'faculty_id' => $question->faculty_id,
                        'course_id' => $question->course_id,
                        'clo' => $clo ?? '',
                        'offer_no' => $offer_no_info->offer_no,
                        'topic_name' => $question->topic_name ?? '',
                        'book_reference' => $question->book_reference ?? '',
                        'difficulty_index' => $question->difficulty_index ?? '',
                        'coginitive_level' => $question->coginitive_level ?? '',
                        'importance' => $question->importance,
                        'same_question_marks' => $request->marks_per_question ?? '',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                // Insert all questions at once
                DB::table('qb_paper_questions_fest')->insert($insertData);
                // Commit transaction if everything is successful
                DB::commit();

                return response()->json(['success' => 'Paper created successfully', 'offer_no' => $request->offer_no]);
                // }
            }
        } catch (\Exception $e) {
            // Roll back the transaction if something goes wrong
            DB::rollBack();
            return response()->json(['error' => 'Error occurred: ' . $e->getMessage()], 500);
        }
    }

    // ====================  fop paper Examination screen start
    function facultyOfPharmacyExaminationPaperList(Request $request)
    {

        // $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
        // // dd( $switch_On_Or_Off);
        // if ($switch_On_Or_Off) {

        //     $getOffer_no_with_info = DB::table('qb_fest_paper')
        //         ->select(
        //             'qb_fest_paper.*',
        //             'programs.program_short_name as programs_program_short_name',
        //             'courses.course_id as courses_course_id',
        //             'courses.course_code as courses_course_code',
        //             'courses.course_title as courses_course_title',
        //             'faculties.faculty_short_name as faculties_faculty_short_name',
        //             'active_offerings.offer_type as active_offerings_offer_type',
        //             'employees.emp_name as teacher_name',
        //             'all_offerings.offer_no as all_offer_no',
        //             'all_offerings.project_id as all_offering_project_id',
        //         )
        //         ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fest_paper.user_id')
        //         ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
        //         ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
        //         ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
        //         ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
        //         // ->leftJoin(DB::raw("all_offerings"), function ($join) {
        //         //     $join->on(DB::raw("TO_CHAR(all_offerings.offer_no)"), '=', 'qb_fest_paper.offer_no');
        //         // })
        //         ->where('qb_fest_paper.faculty_id', '4')
        //         // ->where('all_offerings.project_id', '=', Auth::user()->project_id)
        //         // ->where('qb_fest_paper.faculty_id', '<>', '5')
        //         ->orderBy('created_at', 'desc')
        //         ->distinct()
        //         ->get();
        //     // dd($getOffer_no_with_info);
        //     return view('qbank.papers.paper-fest.papers_examination_list_fop', ['getOffer_no_with_info' => $getOffer_no_with_info]);
        // } else {
        //     return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        // }


        // dd($request->input('facultyId'));
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
        if ($switch_On_Or_Off) {
            $getCampus = SacampusempWise::where('emp_id', auth()->user()->emp_id)->where('status', '1')->first()->project_ids;

            $facultyId = trim($request->input('facultyId'));
            $offer_no = trim($request->input('offer_no'));
            $fromDateInput = $request->input('end_date');
            $toDateInput = $request->input('start_date');     // e.g. 09-APR-25
            // dd($offer_no);
            // dd($fromDateInput, $toDateInput,  $facultyId);




            // dd($fromDate, $toDate,  $facultyId);
            if (!empty($facultyId) || !empty($offer_no)) {
                $getOffer_no_with_info = DB::table('qb_fest_paper')
                    ->select(
                        'qb_fest_paper.*',
                        'programs.program_short_name as programs_program_short_name',
                        'courses.course_id as courses_course_id',
                        'courses.course_code as courses_course_code',
                        'courses.course_title as courses_course_title',
                        'faculties.faculty_short_name as faculties_faculty_short_name',
                        'active_offerings.offer_type as active_offerings_offer_type',
                        'employees.emp_name as teacher_name',
                        'all_offerings.offer_no as all_offer_no',
                        'all_offerings.project_id as all_offering_project_id',
                    )
                    ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fest_paper.user_id')
                    ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
                    ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
                    ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
                    ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
                    ->leftJoin(DB::raw("all_offerings"), function ($join) {
                        $join->on(DB::raw("TO_CHAR(all_offerings.offer_no)"), '=', 'qb_fest_paper.offer_no');
                    })

                    ->when($facultyId, function ($query, $facultyId) {
                        $query->where('qb_fest_paper.faculty_id', $facultyId);
                    })
                    ->when($offer_no, function ($query, $offer_no) {
                        $query->where('qb_fest_paper.offer_no', $offer_no);
                    })
                    ->when($fromDateInput, function ($query, $fromDateInput) {
                        $query->whereRaw("TRUNC(qb_fest_paper.created_at) >= DATE '$fromDateInput'");
                    })
                    ->when($toDateInput, function ($query, $toDateInput) {
                        $query->whereRaw("TRUNC(qb_fest_paper.created_at) <= DATE '$toDateInput'");
                    })
                    ->when($getCampus, function ($query) use ($getCampus) {
                        $query->whereIn('all_offerings.project_id', $getCampus);
                    })
                    // ->when(Auth::user()->emp_id == '1004756', function ($query) {
                    //     $query->whereIn('all_offerings.project_id', ['1']);
                    // }, function ($query) {
                    //     $query->where('all_offerings.project_id', '=', Auth::user()->project_id);
                    // })
                    // ->when(Auth::user()->emp_id == '1004756', function ($query) {
                    //     $query->where('all_offerings.project_id', '=', '1');
                    // }, function ($query) {
                    //     $query->where('all_offerings.project_id', '!=', '1');
                    // })

                    ->where('qb_fest_paper.faculty_id', '=', '4')
                    ->orderBy('created_at', 'desc')
                    ->distinct()
                    ->get();

                return view('qbank.papers.paper-fest.papers_examination_list_fop', ['getOffer_no_with_info' => $getOffer_no_with_info]);
            } else {
                return view('qbank.papers.paper-fest.papers_examination_list_fop', ['getOffer_no_with_info' => []]);
            }
        } else {
            return view('qbank.papers.paper-fest.papers_examination_list_fop', ['getOffer_no_with_info' => []]);

            // return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }

    // ====================  fop paper Examination screen end

    // fop paper download start

    // fop paper download end

    public function facultyOfPharmacyPaperDownload(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;
        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $emp_code = auth()->user()->emp_id;
            $localIP = $_SERVER["REMOTE_ADDR"];
            $clientIP = $request->ip();
            $clientIP = gethostbyaddr($clientIP);

            // Combine name for the download file
            $paperGeneration = DB::table('qb_fest_paper')->where('id', '=', $id)->first();
            $courseget = DB::table('courses')->where('course_id', '=', $paperGeneration->course_id)->first();
            $programget = DB::table('programs')->where('program_id', '=', $paperGeneration->program_id)->first();
            $facultyget = DB::table('faculties')->where('faculty_id', '=', $paperGeneration->faculty_id)->first();

            $getCombineName =
                ($programget->program_short_name ? $programget->program_short_name : '') . '-' .
                ($facultyget->faculty_short_name ? $facultyget->faculty_short_name : '') . '-' .
                ($paperGeneration->offer_no ? $paperGeneration->offer_no : '') . '-' .
                ($courseget->course_title ? $courseget->course_title : '');
            $datajsn = DB::table('all_offerings')->where('offer_no', $paperGeneration->offer_no)->get();
            $jsonData = $datajsn->toJson();
            $download_date = date('y-M-d H:i:s');
            $datajsn = DB::table('all_offerings')->where('offer_no', $request->offer_no)->get();
            $jsonData = $datajsn->toJson();
            // Log the download action
            $getCombineName = preg_replace('/[^A-Za-z0-9 ]/', '-', $getCombineName);

            $paper_detail = [
                'emp_id' => $emp_code,
                'course_title' => $id . '-' . $getCombineName . '-' . $jsonData,
                'uploaded_date' => $download_date,
                'page_name' => url()->current(),
                'paper_type' => 'objective',
                'ip' => $localIP,
                'sys_name' => $clientIP,
                'action' => 'Download',
                'created_at' => Carbon::now()
            ];

            DB::table('online_paper_sub_log')->insert($paper_detail);

            // Get paper questions
            $secret = DB::table('safaculty_eds')->where('faculty_id', $paperGeneration->faculty_id)->where('status', '1')->first();

            $facultySecret = isset($secret) ? $secret->faculty_no : 100000;
            $paper = DB::table('qb_paper_questions_fest')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
            // $paperDetails = DB::table('qb_fest_paper_details')->where('qb_fest_paper_id', $paperGeneration->id)->get();
            // $totalNeedNoOfQuestions = 0;
            // $finalQuestions = collect();
            // $shortages = [];


            // foreach ($paperDetails as $detail) {
            //     $topicIds = json_decode($detail->fop_topic_ids, true);
            //     $questionCounts = json_decode($detail->fop_topic_wise_number_of_questions, true);

            //     foreach ($topicIds as $index => $topicId) {
            //         $requiredCount = (int) ($questionCounts[$index] ?? 0);
            //         $totalNeedNoOfQuestions += $requiredCount;




            //         $query =   DB::table('qb_questions_fest')
            //             ->where('course_id', $paperGeneration->course_id)
            //             ->where('program_id', $paperGeneration->program_id)
            //             ->where('faculty_id', $paperGeneration->faculty_id)
            //             ->where('q_type_term', $paperGeneration->paper_term)
            //             ->where('status', 'Approved')
            //             ->where('topic_name', (string) $topicId);
            //         if (!is_null($paperGeneration->paper_term_q)) {
            //             // Yahan assume kar rahe hain ki ye ek array hai
            //             $query->whereIn('paper_term_q', is_array($paperGeneration->paper_term_q) ? $paperGeneration->paper_term_q : [$paperGeneration->paper_term_q]);
            //         }
            //         $topicQuestions = $query
            //             ->inRandomOrder()
            //             ->take($requiredCount)
            //             ->get();


            //         $countFound = $topicQuestions->count();
            //         $shortage = $requiredCount - $countFound;

            //         if ($shortage > 0) {
            //             $shortages[] = [
            //                 'topic_id' => $topicId,
            //                 'required' => $requiredCount,
            //                 'found' => $countFound,
            //                 'shortage' => $shortage,
            //             ];
            //         }

            //             $finalQuestions = $finalQuestions->merge($topicQuestions)->unique('id');



            //         if ($shortage > 0) {


            //             $query =  DB::table('qb_questions_fest')
            //                 ->where('course_id', $paperGeneration->course_id)
            //                 ->where('program_id', $paperGeneration->program_id)
            //                 ->where('faculty_id', $paperGeneration->faculty_id)
            //                 ->where('q_type_term', $paperGeneration->paper_term)
            //                 ->where('status', 'Approved')
            //                 ->whereNotIn('id', $finalQuestions->pluck('id'))
            //                 ->whereIn('topic_name', array_map('strval', $topicIds));
            //             if (!is_null($paperGeneration->paper_term_q)) {
            //                 // Yahan assume kar rahe hain ki ye ek array hai
            //                 $query->whereIn('paper_term_q', is_array($paperGeneration->paper_term_q) ? $paperGeneration->paper_term_q : [$paperGeneration->paper_term_q]);
            //             }
            //             $fillers = $query
            //                 ->inRandomOrder()
            //                 ->take($shortage)
            //                 ->get();


            //             $fillersFound = $fillers->count();
            //           $finalQuestions = $finalQuestions->merge($fillers)->unique('id');


            //             if ($fillersFound < $shortage) {
            //                 $shortages[] = [
            //                     'topic_id' => $topicId,
            //                     'filler_required' => $shortage,
            //                     'filler_found' => $fillersFound,
            //                     'filler_shortage' => $shortage - $fillersFound,
            //                 ];
            //             }
            //         }
            //     }
            // }

            // // Final: sirf questions ki IDs array mein
            // $questionIds = $finalQuestions->pluck('id')->toArray();
            $paperDetails = DB::table('qb_fest_paper_details')
                ->where('qb_fest_paper_id', $paperGeneration->id)
                ->get();

            $totalNeedNoOfQuestions = 0;
            $finalQuestions = collect();
            $shortages = [];

            $paperTermQ = is_array($paperGeneration->paper_term_q)
                ? $paperGeneration->paper_term_q
                : json_decode($paperGeneration->paper_term_q, true);
            $paperTermQ = is_array($paperTermQ) ? $paperTermQ : [$paperTermQ];
            // dd($paperTermQ );
            // Step 1: Count total questions needed
            foreach ($paperDetails as $detail) {
                $topicIds = json_decode($detail->fop_topic_ids, true);
                $questionCounts = json_decode($detail->fop_topic_wise_number_of_questions, true);

                foreach ($topicIds as $index => $topicId) {
                    $totalNeedNoOfQuestions += (int) ($questionCounts[$index] ?? 0);
                }
            }

            // dd($totalNeedNoOfQuestions,$topicIds,$questionCounts);

            // Step 2: Collect topic-wise questions
            foreach ($paperDetails as $detail) {
                $topicIds = json_decode($detail->fop_topic_ids, true);
                $questionCounts = json_decode($detail->fop_topic_wise_number_of_questions, true);

                foreach ($topicIds as $index => $topicId) {
                    if ($finalQuestions->count() >= $totalNeedNoOfQuestions) {
                        break 2;
                    }

                    $requiredCount = (int) ($questionCounts[$index] ?? 0);

                    $query = DB::table('qb_questions_fest')
                        ->where('course_id', $paperGeneration->course_id)
                        ->where('faculty_id', $paperGeneration->faculty_id)
                        ->where('status', 'Approved')
                        ->where('topic_name', (string) $topicId)
                        ->whereNotIn('id', $finalQuestions->pluck('id'));

                    if (!empty($paperTermQ)) {
                        $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                    }

                    $topicQuestions = $query->inRandomOrder()
                        ->take($requiredCount)
                        ->get();

                    $countFound = $topicQuestions->count();
                    $shortage = $requiredCount - $countFound;

                    if ($shortage > 0) {
                        $shortages[] = [
                            'topic_id' => $topicId,
                            'required' => $requiredCount,
                            'found' => $countFound,
                            'shortage' => $shortage,
                        ];
                    }

                    $topicQuestions = $topicQuestions->take($totalNeedNoOfQuestions - $finalQuestions->count());
                    $finalQuestions = $finalQuestions->merge($topicQuestions);
                }
            }

            // Step 3: Fill remaining questions if still short
            if ($finalQuestions->count() < $totalNeedNoOfQuestions) {
                $remaining = $totalNeedNoOfQuestions - $finalQuestions->count();

                $query = DB::table('qb_questions_fest')
                    ->where('course_id', $paperGeneration->course_id)
                    ->where('faculty_id', $paperGeneration->faculty_id)
                    ->where('status', 'Approved')
                    ->whereNotIn('id', $finalQuestions->pluck('id'));

                if (!empty($paperTermQ)) {
                    $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                }

                // Get all topic IDs for fallback (same course/faculty)
                $allTopicIds = [];
                foreach ($paperDetails as $detail) {
                    $allTopicIds = array_merge($allTopicIds, json_decode($detail->fop_topic_ids, true));
                }
                $allTopicIds = array_unique($allTopicIds);
                $query->whereIn('topic_name', $allTopicIds);

                $extraQuestions = $query->inRandomOrder()
                    ->take($remaining)
                    ->get();

                $finalQuestions = $finalQuestions->merge($extraQuestions);

                if ($extraQuestions->count() < $remaining) {
                    $shortages[] = [
                        'type' => 'general_shortage',
                        'required' => $remaining,
                        'found' => $extraQuestions->count(),
                        'shortage' => $remaining - $extraQuestions->count(),
                    ];
                }
            }

            // Final result
            // $questionIds = $finalQuestions->pluck('id')->toArray();



            $questionIds = $finalQuestions->pluck('id')->toArray();
            // dd($questionIds);
            // dd([
            //     'total_needed' => $totalNeedNoOfQuestions,
            //     'collected' => $finalQuestions->count(),
            //     'shortages' => $shortages,
            //     'question_ids' => $questionIds
            // ]);
            // dd($finalQuestions->count(), $totalNeedNoOfQuestions);

            // dd($questionIds, $totalNeedNoOfQuestions);

            TempSyncX14::create([
                'qids_json' => '{PID: ' . $paperGeneration->id . '} ' . json_encode($questionIds) . json_encode([
                    'total_collected' => $finalQuestions->count(),
                    'shortages' => $shortages,
                ]),
                'click_time' => Carbon::now(),
                'r_m_dindex_json' => $totalNeedNoOfQuestions . ' -FOP-',
                'program_id' => $paperGeneration->program_id,
                'course_id' => $paperGeneration->course_id,
                'faculty_id' => $paperGeneration->faculty_id,
                'offer_no' => $paperGeneration->offer_no,
                'click_id' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),


            ]);
            // dd($questionIds);
            // dd([
            //     'total_needed' => $totalNeedNoOfQuestions,
            //     'total_found' => $finalQuestions->count(),
            //     'shortages' => $shortages,
            //     'question_ids_array' => $questionIds,
            // ]);
            //             if (empty($questionIds)) {
            //     echo "Question IDs array is empty!";
            // } else {
            //     foreach ($questionIds as $pap) {
            //         echo "Question ID: " . $pap . "\n";
            //     }
            // }
            // exit;


            $paper_questions = [];

            // foreach ($paper as $pap) {
            foreach ($questionIds as $pap) {
                $questions = DB::table('qb_questions_fest')
                    ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
                    ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
                    ->where('qb_questions_fest.id', '=', $pap)
                    ->select(
                        'qb_questions_fest.id as question_id',
                        'qb_questions_fest.question as question_text',
                        'qb_questions_fest.q_marks as question_marks',
                        'qb_questions_fest.q_clo_column as question_q_clo_column',
                        'qb_answers_fest.opt1',
                        'qb_answers_fest.opt1_status',
                        'qb_answers_fest.opt2',
                        'qb_answers_fest.opt2_status',
                        'qb_answers_fest.opt3',
                        'qb_answers_fest.opt3_status',
                        'qb_answers_fest.opt4',
                        'qb_answers_fest.opt4_status',
                        'qb_answers_fest.opt5',
                        'qb_answers_fest.opt5_status',
                        'qb_images_fest.id as image_id',
                        'qb_images_fest.question_image_upload as image_name'
                    )
                    ->first();


                if ($questions) {
                    $decryptedQuestion = NotificationHelper::customEcrypto($questions->question_text, $facultySecret);
                    // dd( $decryptedQuestion);
                    // Clean options using the helper method for index 1 to 4
                    $questions->question_text = str_replace("&", "and", $decryptedQuestion);
                    $questions->opt1 = NotificationHelper::cleanOption($questions->opt1, 1);
                    $questions->opt2 = NotificationHelper::cleanOption($questions->opt2, 1);
                    $questions->opt3 = NotificationHelper::cleanOption($questions->opt3, 1);
                    $questions->opt4 = NotificationHelper::cleanOption($questions->opt4, 1);
                    $questions->opt5 = NotificationHelper::cleanOption($questions->opt5, 1); // Optional, index 5 won't trigger the replacement
                }

                array_push($paper_questions, $questions);
            }
            // dd($paper_questions);
            $txtFileName = 'paper_f' . $id . $getCombineName . '.txt';
            $xmlFileName = 'paper_f' . $id . $getCombineName . '.xml';

            // Clear the text file content before writing to prevent duplication
            Storage::put($txtFileName, '');

            // Append paper questions to text file
            foreach ($paper_questions as $index => $pap_ques) {
                if ($pap_ques !== null && is_object($pap_ques)) {
                    $questionString = $pap_ques->question_text . ': ' .
                        (isset($pap_ques->image_id) ? url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) : '') .
                        ' [' . $pap_ques->question_id . ']';

                    if ($index === 0) {
                        Storage::put($txtFileName, $questionString);
                    } else {
                        Storage::append($txtFileName, "\n" . $questionString);
                    }

                    if (isset($pap_ques->image_id)) {
                        Storage::append($txtFileName, "\nFollow these steps:\n1. Copy the image link below and paste it in your browser:\n" .
                            url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) . "\n" .
                            "2. Then you will see an image of your question.\n");
                    }

                    // foreach (range(1, 5) as $optNum) {
                    //     $optKey = 'opt' . $optNum;
                    //     if (!empty($pap_ques->$optKey)) {
                    //         Storage::append($txtFileName, trim($pap_ques->$optKey));
                    //     }
                    // }

                    foreach (range(1, 5) as $optNum) {
                        $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
                        if (isset($pap_ques->$optKey)) {
                            $prefix = chr(64 + $optNum) . ') '; // A), B), ..., E)
                            $value = trim($pap_ques->$optKey);

                            // Skip if value is null or empty AFTER trimming
                            if ($value === '' || $value === null) {
                                continue;
                            }

                            // Convert integer 0 to string "0"
                            if ($value === '0' || $value === 0) {
                                $value = $prefix . '"0"';
                            } else {
                                // Add prefix if not already present
                                if (substr($value, 0, 3) !== $prefix) {
                                    $value = $prefix . $value;
                                }
                            }

                            // Save value
                            Storage::append($txtFileName, $value);
                        }
                    }

                    foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
                        if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
                            Storage::append('paper_f' . $id . $getCombineName . '.txt', 'ANSWER: ' . $answer);
                        }
                    }
                }
            }

            $xml = new SimpleXMLElement('<quiz></quiz>');

            foreach ($paper_questions as $pap_ques) {
                if ($pap_ques !== null && is_object($pap_ques)) {
                    // Add a new question element
                    $questionXML = $xml->addChild('question');
                    $questionXML->addAttribute('type', 'multichoice');

                    // Add question name and text
                    $nameXML = $questionXML->addChild('name');
                    $decryptedQuestion = NotificationHelper::customEcrypto($pap_ques->question_text, $facultySecret);
                    $nameXML->addChild('text', htmlspecialchars($decryptedQuestion));

                    // $nameXML->addChild('text', htmlspecialchars($pap_ques->question_text));

                    // Add question text
                    $questiontextXML = $questionXML->addChild('questiontext', '', 'html');
                    if (isset($pap_ques->image_id)) {
                        // $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
                        $url = 'https://ums.hamdard.edu.pk/public/qbank/fest_image_upload/' . $pap_ques->image_name;

                        $contextOptions = [
                            "ssl" => [
                                "verify_peer" => false,
                                "verify_peer_name" => false,
                                "allow_self_signed" => true,
                            ]
                        ];

                        $context = stream_context_create($contextOptions);

                        // Get the image data securely (with SSL checks disabled)
                        $imageData = file_get_contents($url, false, $context);

                        if ($imageData === false) {
                            // Fallback or error handling
                            $imgTag = '<p>Image not available</p>';
                        } else {
                            // Detect MIME type using finfo
                            $finfo = new \finfo(FILEINFO_MIME_TYPE);
                            $mimeType = $finfo->buffer($imageData);

                            $base64Image = base64_encode($imageData);
                            $imageSrc = "data:$mimeType;base64,$base64Image";

                            $imgTag = '<img width="450" height="150px" src="' . $imageSrc . '" />';
                        }

                        // $questionXML->addChild('image', $imgTag);
                        // }
                        $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $imgTag . ']]>');
                    } else {
                        $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ']]>');
                    }

                    // Add other necessary elements
                    $questionXML->addChild('defaultgrade', '1.0000000');
                    $questionXML->addChild('penalty', '0.0000000');
                    $questionXML->addChild('hidden', '0');
                    $questionXML->addChild('single', 'true');
                    $questionXML->addChild('shuffleanswers', 'true');
                    $questionXML->addChild('answernumbering', 'abc');

                    // Image handling

                    // Options
                    foreach (range(1, 5) as $optNum) {
                        $optKey = 'opt' . $optNum;
                        if (!empty($pap_ques->$optKey)) {
                            $answerXML = $questionXML->addChild('answer');
                            $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
                            $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
                            $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
                        }
                    }

                    // Correct answer handling
                    $correctAnswer = '';
                    foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
                        if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
                            $correctAnswer .= 'ANSWER: ' . $answer . ' ';
                        }
                    }
                    $questionXML->addChild('correct_answer', trim($correctAnswer));
                }
            }

            // Save XML to a file
            $xmlContent = $xml->asXML();
            $xmlContent = str_replace("&lt;", "<", $xmlContent);
            $xmlContent = str_replace("&gt;", ">", $xmlContent);
            // $xmlContent = str_replace("A) ", "", $xmlContent);
            // $xmlContent = str_replace("B) ", "", $xmlContent);
            // $xmlContent = str_replace("C) ", "", $xmlContent);
            // $xmlContent = str_replace("D) ", "", $xmlContent);
            // $xmlContent = str_replace("E) ", "", $xmlContent);
            $xmlContent = str_replace("Please See Your Question on this url", "Please See Your Question on this image", $xmlContent);

            $fileName = 'paper_f' . $id . $getCombineName . '.xml';
            Storage::disk('local')->put($fileName, $xmlContent);

            // return response()->download(storage_path("app/$fileName"));
            // Create XML file
            // $xml = new SimpleXMLElement('<quiz></quiz>');

            // foreach ($paper_questions as $pap_ques) {
            //     if ($pap_ques !== null && is_object($pap_ques)) {
            //         $questionXML = $xml->addChild('<question type="multichoice">');
            //         $questionXML->addChild('name');

            //         $questionXML->addChild('text', htmlspecialchars($pap_ques->question_text));
            //         $questionXML->addChild('marks', $pap_ques->question_marks);

            //         if (isset($pap_ques->image_id)) {
            //             $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
            //             $mimeType = File::mimeType($imagePath);
            //             $imageData = base64_encode(File::get($imagePath));
            //             $imageSrc = "data:$mimeType;base64," . $imageData;
            //             $imgTag = '<img src="' . $imageSrc . '" />';
            //             $questionXML->addChild('image')->addCData($imgTag);
            //         }

            //         $optionsXML = $questionXML->addChild('options');
            //         foreach (range(1, 5) as $optNum) {
            //             $optKey = 'opt' . $optNum;
            //             if (!empty($pap_ques->$optKey)) {
            //                 $optionsXML->addChild('option', htmlspecialchars($pap_ques->$optKey));
            //             }
            //         }

            //         $correctAnswer = '';
            //         foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
            //             if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
            //                 $correctAnswer .= 'ANSWER: ' . $answer . ' ';
            //             }
            //         }
            //         $questionXML->addChild('correct_answer', trim($correctAnswer));

            //     }
            // }

            // Storage::put($xmlFileName, $xml->asXML());

            // // Return download links for both files
            $txtFilePath = storage_path('app/' . $txtFileName);
            $xmlFilePath = storage_path('app/' . $xmlFileName);

            // // Use a zip file to provide both files in a single download
            $zipFileName = 'paper_' . $id . $getCombineName . '_downloads.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            // // Create a zip file with both the TXT and XML
            $zip = new \ZipArchive;
            if ($zip->open($zipFilePath, \ZipArchive::CREATE) === TRUE) {
                $zip->addFile($txtFilePath, $txtFileName);
                $zip->addFile($xmlFilePath, $xmlFileName);
                $zip->close();
            }

            // Initiate download of the zip file
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    // fop paper create end

    // subjective paper start


    function facultyOfPharmacySubjectivePaperList($offer_no)
    {
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;

        if ($switch_On_Or_Off) {
            $offer_no = base64_decode($offer_no);
            $getOffer_no_with_info = DB::table('qb_fop_paper_subjectives')
                ->select(
                    'qb_fop_paper_subjectives.*',
                    'programs.program_short_name as programs_program_short_name',
                    'courses.course_id as courses_course_id',
                    'courses.course_code as courses_course_code',
                    'courses.course_title as courses_course_title',
                    'faculties.faculty_short_name as faculties_faculty_short_name',
                    'active_offerings.offer_type as active_offerings_offer_type',
                )
                ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fop_paper_subjectives.course_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_fop_paper_subjectives.course_id')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_fop_paper_subjectives.program_id')
                ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fop_paper_subjectives.faculty_id')
                ->where('qb_fop_paper_subjectives.faculty_id', 4)
                ->where('qb_fop_paper_subjectives.offer_no', $offer_no)
                ->distinct()
                ->get();
            $emp_id = auth()->user()->emp_id ?? '';

            $pluck_topicIds = DB::table('qb_questions_fest')->where(['user_id' => $emp_id, 'offer_no' => $offer_no])->groupBy('topic_name')->pluck('topic_name');

            return view('qbank.papers.paper-fest.papers_list_fop_subjective', ['getOffer_no_with_info' => $getOffer_no_with_info, 'offer_no' => $offer_no, 'topics' => $pluck_topicIds]);
        } else {
            return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }

    function facultyOfPharmacySubjectivePaperCreate($offer_no)
    {


        $offer_no = base64_decode($offer_no);
        $result_mid = DB::table('qb_questions_fop_subjectives')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('qb_questions_fop_subjectives')
            ->selectRaw("
                COUNT(*) AS over_all_total_count,
               COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
                COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
                COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
                COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
                COUNT(CASE WHEN status = 'New' THEN 1 END) +
                COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
                COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
            ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'FINAL TERM')
            ->first();

        $result_CLO_count_mid = DB::table('qb_questions_fop_subjectives')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();
        $result_CLO_count_final = DB::table('qb_questions_fop_subjectives')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('qb_questions_fop_subjectives')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();
        $result_topic_name_count_mid = DB::table('qb_questions_fop_subjectives')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $paperCount = DB::table('qb_fop_paper_subjectives')->where('qb_fop_paper_subjectives.offer_no', $offer_no)->count();
        $emp_id = auth()->user()->emp_id ?? '';
        $activeOffering_info = DB::table('active_offerings')->where(['emp_id' => $emp_id, 'offer_no' => $offer_no])->first();



        $pluck_topicIds = DB::table('qb_questions_fop_subjectives')->where(['course_id' => $activeOffering_info->course_id])->groupBy('topic_name')->pluck('topic_name');


        if ($paperCount > 1) {

            return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again! ');
        } else if (count($pluck_topicIds) < 0) {

            return redirect()->back()->with('success', 'You dont have select any topic in Q-bank! ');
        } else {

            $get_topics = DB::table('qb_fop_course_with_topics')->whereIn('id', $pluck_topicIds)->get();
            //   dd( $get_topics );
            return view('qbank.papers.paper-fest.create_paper_fop_subjective', ['offer_no' => $offer_no, 'activeOffering_info' => $activeOffering_info, 'get_topics' => $get_topics, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final]);
        }
    }

    function facultyOfPharmacySubjectivePaperCreatePost(Request $request)
    {

        DB::beginTransaction();
        try {



            $userId = Auth::user()->emp_id;
            $offer_nodecode = base64_decode($request->offer_no) ?? '';
            $offer_no_info_for_Paper = DB::table('active_offerings')
                ->where('active_offerings.offer_no', $offer_nodecode)
                ->first();
            $termTypeMap = [
                "mid_Term" => "MID TERM",
                "final_term" => "FINAL TERM"
            ];

            // Fetch 'term_type' from request
            $termTypeArray = $request->input('term_type', []); // Input array from request

            // Convert term_type values using mapping array
            $convertedTerms = array_map(function ($term) use ($termTypeMap) {
                return $termTypeMap[$term] ?? $term; // Use mapping, or keep original if no match
            }, $termTypeArray);
            $numberofQuestionByUserInput = array_sum($request->number_question);
            // dd($convertedTerms);

            // ====================================================================================

            $topicIds = $request->topicIds;
            $numberQuestions = $request->number_question;
            $topicNames = $request->topic_name;
            // dd($topicIds,$numberQuestions);

            // Step 1: Get all counts in a single query (grouped by topic_id)
            $questionCounts = DB::table('qb_questions_fest')
                ->select('topic_name', DB::raw('COUNT(*) as total'))
                ->where('faculty_id', $offer_no_info_for_Paper->faculty_id)
                ->where('course_id', $offer_no_info_for_Paper->course_id)
                ->whereIn('q_type_term', $convertedTerms)
                ->where('status', 'Approved')
                ->whereIn('topic_name', $topicIds)
                ->groupBy('topic_name')
                ->pluck('total', 'topic_name'); // gives [topic_id => total_count]

            // Step 2: Check each topic using in-memory data
            foreach ($topicIds as $index => $topicId) {
                $userInputCount = (int)$numberQuestions[$index];

                if ($userInputCount === 0) continue;

                $requiredCount = round($userInputCount * 2.5);
                $availableCount = $questionCounts[$topicId] ?? 0;

                if ($availableCount < $requiredCount) {
                    return response()->json([
                        'error' => "<div class='alert alert-danger'>
                <b>Attention:</b> You requested <b>{$userInputCount}</b> questions for topic <b>{$topicNames[$index]}</b>,
                but at least <b>{$requiredCount}</b> questions are required in the Question Bank.
            </div>"
                    ], 422);
                }
            }



            // ==========================================================================================

            // dd('stop');
            // $numberofQuestionExist = DB::table('qb_questions_fop_subjectives')
            //     // ->where('program_id', $offer_no_info_for_Paper->program_id)
            //     ->where('faculty_id', $offer_no_info_for_Paper->faculty_id)
            //     ->where('course_id', $offer_no_info_for_Paper->course_id)
            //     ->whereIn('q_type_term', $convertedTerms)
            //     ->whereNotIn('status', ['Archived', 'Reverted'])
            //     ->count();
            // // $mutipleOFTwo =$numberofQuestionByUserInput  *2;
            // $numberofQuestionNeed = $numberofQuestionByUserInput * 2.5 + 1;
            // if (($numberofQuestionByUserInput * 2.5) > $numberofQuestionExist) {
            //     // Perform the necessary action when condition is met
            //     // For example, you might want to add a validation message or logic here
            //     // dd( $numberofQuestionExist.' numberofQuestionExist',$numberofQuestionByUserInput.'numberofQuestionByUserInput','double nhi hai');
            //     return response()->json(['error' => 'Error occurred:  The number of questions you are setting up must be at least ' . $numberofQuestionNeed . 'of the available questions in the Q-bank. Existing questions: ' . $numberofQuestionExist . ', Your input: ' . $numberofQuestionByUserInput], 422);
            // }

            $paperCount = DB::table('qb_fop_paper_subjectives')->where('offer_no', $offer_nodecode)->count();

            if ($paperCount > 1) {
                return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again!');
            }

            // Fetch offer_no info
            $selectedTerm = $request->selectedTerm == 'final' ? 'FINAL TERM' : ($request->selectedTerm == 'mid' ? 'MID TERM' : null);

            // dd(  $selectedTerm);
            $checkPaperExist = DB::table('qb_fop_paper_subjectives')
                ->where('offer_no', $offer_nodecode)
                ->where('PAPER_TERM', $selectedTerm)
                ->where('paper_count', 1)
                ->exists();

            if ($checkPaperExist) {
                return response()->json([
                    'error' => "You have already set up the " . $selectedTerm . " paper. You cannot set it up again!!!!",
                ], 422);
            } else {
                // Insert into qb_fop_paper_subjectives and get the ID
                $qb_fest_paper_id = DB::table('qb_fop_paper_subjectives')->insertGetId([
                    'user_id' => Auth::user()->emp_id,
                    'program_id' => $offer_no_info_for_Paper->program_id,
                    'faculty_id' => $offer_no_info_for_Paper->faculty_id,
                    'course_id' => $offer_no_info_for_Paper->course_id,
                    'offer_no' => $offer_no_info_for_Paper->offer_no,
                    'offer_type' => $offer_no_info_for_Paper->offer_type ?? '',
                    'total_marks' => $request->total_marks ?? '',
                    'paper_time' => $request->paper_time ?? '',
                    'total_question' => $request->overAllQuestions ?? '',
                    'per_question_marks' => $request->marks_per_question ?? '',
                    'paper_term' => $selectedTerm,
                    'paper_term_q' => json_encode($convertedTerms),
                    'paper_count' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // Insert into qb_fop_paper_details_subjectives and get the ID
                $fest_paper_detail_id = DB::table('qb_fop_paper_details_subjectives')->insertGetId([
                    'fop_topic_ids' => json_encode($request->topicIds),
                    'qb_fest_paper_id' => $qb_fest_paper_id,
                    'fop_topic_wise_number_of_questions' => json_encode($request->number_question),
                    'topic_name' => json_encode($request->topic_name),
                    'offer_no' => $offer_no_info_for_Paper->offer_no,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                // Gather questions based on total_marks instead of number_question
                // $totalMarks = 0;
                // $selectedQuestionIds = [];
                // $remainingMarks = $request->total_marks;  // Total marks to be assigned

                // // Gather questions from the database
                // $selectedQuestions = DB::table('qb_questions_fop_subjectives')
                //     ->where('course_id', $offer_no_info_for_Paper->course_id)
                //     ->whereIn('topic_name', $request->topicIds)
                //     ->whereIn('q_type_term', $convertedTerms)
                //     ->inRandomOrder() // Shuffle results to get random order
                //     ->get();

                // // dd($selectedQuestions ,$offer_no_info->course_id,$offer_no_info->program_id,$offer_no_info->faculty_id,$request->topicIds);
                // foreach ($selectedQuestions as $question) {
                //     if ($totalMarks >= $remainingMarks) break;

                //     // Skip already selected questions to avoid duplication
                //     if (in_array($question->id, $selectedQuestionIds)) {
                //         continue;
                //     }

                //     // If adding this question's marks exceeds the total required marks, skip it
                //     if ($totalMarks + $question->q_marks > $remainingMarks) {
                //         continue;
                //     }

                //     // Insert the question into the paper
                //     DB::table('qb_paper_questions_fop_subjectives')->insert([
                //         'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                //         'qb_fest_paper_id' => $qb_fest_paper_id,
                //         'qb_questions_fest_id' => $question->id,
                //         'program_id' => $offer_no_info_for_Paper->program_id,
                //         'faculty_id' => $offer_no_info_for_Paper->faculty_id,
                //         'course_id' => $offer_no_info_for_Paper->course_id,
                //         'clo' => $clo ?? '',
                //         'offer_no' => $offer_no_info_for_Paper->offer_no,
                //         'topic_name' => $question->topic_name ?? '',
                //         'book_reference' => $question->book_reference ?? '',
                //         'difficulty_index' => $question->difficulty_index ?? '',
                //         'coginitive_level' => $question->coginitive_level ?? '',
                //         'importance' => $question->importance ?? '',
                //         'same_question_marks' => $question->q_marks ?? '',
                //         'created_at' => Carbon::now(),
                //         'updated_at' => Carbon::now(),
                //     ]);

                //     // Add the marks and store the question ID to prevent duplication
                //     $totalMarks += $question->q_marks;
                //     $selectedQuestionIds[] = $question->id;
                // }
                $totalMarks = 0;
                $selectedQuestionIds = [];
                $remainingMarks = $request->total_marks;

                // Separate topics into two arrays: prioritized and non-prioritized
                $prioritizedTopics = [];
                $nonPrioritizedTopics = [];

                foreach ($request->topicIds as $index => $topicId) {
                    if ($request->number_question[$index] > 0) {
                        $prioritizedTopics[] = $topicId;
                    } else {
                        $nonPrioritizedTopics[] = $topicId;
                    }
                }

                // Fetch questions for prioritized topics
                $prioritizedQuestions = DB::table('qb_questions_fop_subjectives')
                    ->where('course_id', $offer_no_info_for_Paper->course_id)
                    ->whereIn('topic_name', $prioritizedTopics)
                    ->whereIn('q_type_term', $convertedTerms)
                    ->whereNotIn('status', ['Archived', 'Reverted'])
                    ->inRandomOrder()
                    ->get();

                // First, gather questions from prioritized topics
                foreach ($prioritizedQuestions as $question) {
                    if ($totalMarks >= $remainingMarks)
                        break;

                    if (!in_array($question->id, $selectedQuestionIds)) {
                        DB::table('qb_paper_questions_fop_subjectives')->insert([
                            'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                            'qb_fest_paper_id' => $qb_fest_paper_id,
                            'qb_questions_fest_id' => $question->id,
                            'program_id' => $offer_no_info_for_Paper->program_id,
                            'faculty_id' => $offer_no_info_for_Paper->faculty_id,
                            'course_id' => $offer_no_info_for_Paper->course_id,
                            'clo' => $clo ?? '',
                            'offer_no' => $offer_no_info_for_Paper->offer_no,
                            'topic_name' => $question->topic_name ?? '',
                            'book_reference' => $question->book_reference ?? '',
                            'difficulty_index' => $question->difficulty_index ?? '',
                            'coginitive_level' => $question->coginitive_level ?? '',
                            'importance' => $question->importance ?? '',
                            'same_question_marks' => $question->q_marks ?? '',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);

                        $totalMarks += $question->q_marks;
                        $selectedQuestionIds[] = $question->id;
                    }
                }

                // If required marks are not fulfilled, fetch questions from non-prioritized topics
                if ($totalMarks < $remainingMarks) {
                    $nonPrioritizedQuestions = DB::table('qb_questions_fop_subjectives')
                        ->where('course_id', $offer_no_info_for_Paper->course_id)
                        ->whereIn('topic_name', $nonPrioritizedTopics)
                        ->whereIn('q_type_term', $convertedTerms)
                        ->whereNotIn('status', ['Archived', 'Reverted'])
                        ->inRandomOrder()
                        ->get();

                    foreach ($nonPrioritizedQuestions as $question) {
                        if ($totalMarks >= $remainingMarks)
                            break;

                        if (!in_array($question->id, $selectedQuestionIds)) {
                            DB::table('qb_paper_questions_fop_subjectives')->insert([
                                'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                                'qb_fest_paper_id' => $qb_fest_paper_id,
                                'qb_questions_fest_id' => $question->id,
                                'program_id' => $offer_no_info_for_Paper->program_id,
                                'faculty_id' => $offer_no_info_for_Paper->faculty_id,
                                'course_id' => $offer_no_info_for_Paper->course_id,
                                'clo' => $clo ?? '',
                                'offer_no' => $offer_no_info_for_Paper->offer_no,
                                'topic_name' => $question->topic_name ?? '',
                                'book_reference' => $question->book_reference ?? '',
                                'difficulty_index' => $question->difficulty_index ?? '',
                                'coginitive_level' => $question->coginitive_level ?? '',
                                'importance' => $question->importance ?? '',
                                'same_question_marks' => $question->q_marks ?? '',
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]);

                            $totalMarks += $question->q_marks;
                            $selectedQuestionIds[] = $question->id;
                        }
                    }
                }

                // Commit transaction if everything is successful
                DB::commit();

                return response()->json(['success' => 'Paper created successfully', 'offer_no' => $request->offer_no]);
            }
        } catch (\Exception $e) {
            // Roll back the transaction if something goes wrong
            DB::rollBack();
            return response()->json(['error' => 'Error occurred: ' . $e->getMessage()], 500);
        }
    }

    function facultyOfPharmacyExaminationSubjectivePaperList(Request $request)
    {

        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
        if ($switch_On_Or_Off) {
            $getCampus = SacampusempWise::where('emp_id', auth()->user()->emp_id)->where('status', '1')->first()->project_ids;

            $facultyId = trim($request->input('facultyId'));
            $offer_no = trim($request->input('offer_no'));
            $fromDateInput = $request->input('end_date');
            $toDateInput = $request->input('start_date');     // e.g. 09-APR-25
            // dd($offer_no);
            // dd($fromDateInput, $toDateInput,  $facultyId);




            // dd($fromDate, $toDate,  $facultyId);
            if (!empty($facultyId) || !empty($offer_no)) {
                $getOffer_no_with_info = DB::table('qb_fop_paper_subjectives')
                    ->select(
                        'qb_fop_paper_subjectives.*',
                        'programs.program_short_name as programs_program_short_name',
                        'courses.course_id as courses_course_id',
                        'courses.course_code as courses_course_code',
                        'courses.course_title as courses_course_title',
                        'faculties.faculty_short_name as faculties_faculty_short_name',
                        'active_offerings.offer_type as active_offerings_offer_type',
                        'employees.emp_name as teacher_name',
                        'all_offerings.offer_no as all_offer_no',
                        'all_offerings.project_id as all_offering_project_id',
                    )
                    ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fop_paper_subjectives.user_id')
                    ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fop_paper_subjectives.course_id')
                    ->leftJoin('courses', 'courses.course_id', '=', 'qb_fop_paper_subjectives.course_id')
                    ->leftJoin('programs', 'programs.program_id', '=', 'qb_fop_paper_subjectives.program_id')
                    ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fop_paper_subjectives.faculty_id')
                    ->leftJoin(DB::raw("all_offerings"), function ($join) {
                        $join->on(DB::raw("TO_CHAR(all_offerings.offer_no)"), '=', 'qb_fop_paper_subjectives.offer_no');
                    })

                    ->when($facultyId, function ($query, $facultyId) {
                        $query->where('qb_fop_paper_subjectives.faculty_id', $facultyId);
                    })
                    ->when($offer_no, function ($query, $offer_no) {
                        $query->where('qb_fop_paper_subjectives.offer_no', $offer_no);
                    })
                    ->when($fromDateInput, function ($query, $fromDateInput) {
                        $query->whereRaw("TRUNC(qb_fop_paper_subjectives.created_at) >= DATE '$fromDateInput'");
                    })
                    ->when($toDateInput, function ($query, $toDateInput) {
                        $query->whereRaw("TRUNC(qb_fop_paper_subjectives.created_at) <= DATE '$toDateInput'");
                    })
                    ->when($getCampus, function ($query) use ($getCampus) {
                        $query->whereIn('all_offerings.project_id', $getCampus);
                    })
                    // ->when(Auth::user()->emp_id == '1004756', function ($query) {
                    //     $query->whereIn('all_offerings.project_id', ['1']);
                    // }, function ($query) {
                    //     $query->where('all_offerings.project_id', '=', Auth::user()->project_id);
                    // })
                    // ->when(Auth::user()->emp_id == '1004756', function ($query) {
                    //     $query->where('all_offerings.project_id', '=', '1');
                    // }, function ($query) {
                    //     $query->where('all_offerings.project_id', '!=', '1');
                    // })

                    ->where('qb_fop_paper_subjectives.faculty_id', '=', '4')
                    ->orderBy('created_at', 'desc')
                    ->distinct()
                    ->get();

                return view('qbank.papers.paper-fest.papers_examination_list_fop_subjective', ['getOffer_no_with_info' => $getOffer_no_with_info]);
            } else {
                return view('qbank.papers.paper-fest.papers_examination_list_fop_subjective', ['getOffer_no_with_info' => []]);
            }
        } else {
            return view('qbank.papers.paper-fest.papers_examination_list_fop_subjective', ['getOffer_no_with_info' => []]);

            // return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }

    public function facultyOfPharmacySubjectivePaperDownload(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            // If data exists

            $localIP = $_SERVER["REMOTE_ADDR"];
            $clientIP = $request->ip();
            $clientIP = gethostbyaddr($clientIP);

            // Combine name for the download file
            // Combine name for the download file
            $paperGeneration = DB::table('qb_fop_paper_subjectives')->where('id', '=', $id)->first();

            $courseget = DB::table('courses')->where('course_id', '=', $paperGeneration->course_id)->first();
            $programget = DB::table('programs')->where('program_id', '=', $paperGeneration->program_id)->first();
            $facultyget = DB::table('faculties')->where('faculty_id', '=', $paperGeneration->faculty_id)->first();

            $getCombineName =
                ($programget->program_short_name ? $programget->program_short_name : '') . '-' .
                ($facultyget->faculty_short_name ? $facultyget->faculty_short_name : '') . '-' .
                ($paperGeneration->offer_no ? $paperGeneration->offer_no : '') . '-' .
                ($courseget->course_title ? $courseget->course_title : '');
            $datajsn = DB::table('all_offerings')->where('offer_no', $paperGeneration->offer_no)->get();

            $jsonData = $datajsn->toJson();
            $download_date = date('y-M-d H:i:s');

            // Log the download action
            $getCombineName = preg_replace('/[^A-Za-z0-9 ]/', '-', $getCombineName);

            $paper_detail = [
                'emp_id' => $emp_code,
                'course_title' => $id . '-' . $getCombineName . '-' . $jsonData,
                'uploaded_date' => $download_date,
                'page_name' => url()->current(),
                'paper_type' => 'Subjective Urdu BTN',
                'ip' => $localIP,
                'sys_name' => $clientIP,
                'action' => 'Download Subjective',
                'created_at' => Carbon::now()

            ];

            DB::table('online_paper_sub_log')->insert($paper_detail);
            $offer_no_info = DB::table('active_offerings')
                ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')
                ->where('active_offerings.offer_no', $paperGeneration->offer_no)
                ->first();

            $paperTermQ = is_array($paperGeneration->paper_term_q)
                ? $paperGeneration->paper_term_q
                : json_decode($paperGeneration->paper_term_q, true);
            $paperTermQ = is_array($paperTermQ) ? $paperTermQ : [$paperTermQ];
            //         $questions = DB::table('qb_questions_fop_subjectives')
            // // ->where('course_id', $paperGeneration->course_id)
            // ->where('faculty_id', $paperGeneration->faculty_id)
            // ->whereIn('Q_TYPE_TERM', [$paperTermQ])

            // ->limit(5)
            // ->get();

            // dd($questions,'wwewee');
            // Get paper questions
            $paperDetailsRows = DB::table('qb_fop_paper_details_subjectives')
                ->where('qb_fest_paper_id', $paperGeneration->id)
                ->get();
            //    dd($paperGeneration->paper_term_q);

            $totalQuestionsNeeded = $paperGeneration->total_question;
            $totalMarksAllowed = $paperGeneration->total_marks;

            $finalQuestions = collect();
            $accumulatedMarks = 0;
            $accumulatedQuestions = 0;

            // Loop all rows in paper details
            foreach ($paperDetailsRows as $paperDetails) {
                $topicIds = json_decode($paperDetails->fop_topic_ids); // eg: ["924", "925", "927"]
                // $topicWiseCounts = json_decode($paperDetails->fop_topic_wise_number_of_questions); // eg: ["2", "2", "2"]
                $topicWiseCounts = json_decode($paperDetails->fop_topic_wise_number_of_questions ?? '[]');
                if (!is_array($topicWiseCounts)) continue;

                foreach ($topicIds as $index => $topicId) {
                    // Remaining questions needed from total allowed
                    $remainingQuestionsAllowed = $totalQuestionsNeeded - $accumulatedQuestions;

                    if ($remainingQuestionsAllowed <= 0) {
                        break 2; // Break both loops if total questions reached
                    }

                    $requiredCount = min($remainingQuestionsAllowed, $topicWiseCounts[$index]);

                    // Get questions for this topic
                    // $questions = DB::table('qb_questions_fop_subjectives')
                    //     ->where('topic_name', $topicId) // ya topic_id agar aapka db me aisa hai toh
                    //     ->where('program_id', $paperGeneration->program_id)
                    //     ->where('course_id', $paperGeneration->course_id)
                    //     ->where('faculty_id', $paperGeneration->faculty_id)
                    //     ->inRandomOrder()
                    //     ->limit($requiredCount)
                    //     ->get();


                    $query = DB::table('qb_questions_fop_subjectives')
                        ->where('topic_name', $topicId) // ya topic_id agar aapka db me aisa hai toh
                        // ->where('program_id', $paperGeneration->program_id)
                        ->where('course_id', $paperGeneration->course_id)
                        ->where('faculty_id', $paperGeneration->faculty_id)
                        ->whereNotIn('id', $finalQuestions->pluck('id')->toArray());

                    if (!is_null($paperGeneration->paper_term_q)) {
                        // Yahan assume kar rahe hain ki ye ek array hai
                        $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                    }

                    $questions = $query
                        ->inRandomOrder()
                        ->limit($requiredCount)
                        ->get();
                    // dd($questions,'dasd');
                    // dd($finalQuestions->pluck('id')->toArray());

                    foreach ($questions as $q) {
                        if (($accumulatedMarks + $q->q_marks) <= $totalMarksAllowed && $accumulatedQuestions < $totalQuestionsNeeded) {
                            $finalQuestions->push($q);
                            $accumulatedMarks += $q->q_marks;
                            $accumulatedQuestions++;
                        }
                    }

                    if ($accumulatedMarks >= $totalMarksAllowed || $accumulatedQuestions >= $totalQuestionsNeeded) {
                        break 2; // Done selecting questions
                    }
                }
            }

            // Agar abhi bhi questions ya marks baki hain to baki topics se extra questions le lo
            if ($accumulatedQuestions < $totalQuestionsNeeded && $accumulatedMarks < $totalMarksAllowed) {
                $remainingCount = $totalQuestionsNeeded - $accumulatedQuestions;

                // Collect all topic ids from all rows for fallback
                $allTopicIds = [];

                foreach ($paperDetailsRows as $pd) {
                    $ids = json_decode($pd->fop_topic_ids);
                    if (is_array($ids)) {
                        $allTopicIds = array_merge($allTopicIds, $ids);
                    }
                }

                $allTopicIds = array_unique($allTopicIds);


                // $remainingQuestions = DB::table('qb_questions_fop_subjectives')
                //     ->whereIn('topic_name', $allTopicIds)
                //     ->where('program_id', $paperGeneration->program_id)
                //     ->where('course_id', $paperGeneration->course_id)
                //     ->where('faculty_id', $paperGeneration->faculty_id)
                //     ->whereNotIn('id', $finalQuestions->pluck('id')->toArray())
                //     ->whereIn('paper_term_q', $paperGeneration->paper_term_q)
                //     ->inRandomOrder()
                //     ->limit($remainingCount)
                //     ->get();

                $query = DB::table('qb_questions_fop_subjectives')
                    ->whereIn('topic_name', $allTopicIds)
                    // ->where('program_id', $paperGeneration->program_id)
                    ->where('course_id', $paperGeneration->course_id)
                    ->where('faculty_id', $paperGeneration->faculty_id)
                    ->whereNotIn('id', $finalQuestions->pluck('id')->toArray());

                if (!is_null($paperGeneration->paper_term_q)) {
                    // Yahan assume kar rahe hain ki ye ek array hai
                    $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                    // $query->whereIn('q_type_term', is_array($paperGeneration->paper_term_q) ? $paperGeneration->paper_term_q : [$paperGeneration->paper_term_q]);
                }

                $remainingQuestions = $query
                    ->inRandomOrder()
                    ->limit($remainingCount)
                    ->get();


                foreach ($remainingQuestions as $q) {
                    if (($accumulatedMarks + $q->q_marks) <= $totalMarksAllowed && $accumulatedQuestions < $totalQuestionsNeeded) {
                        $finalQuestions->push($q);
                        $accumulatedMarks += $q->q_marks;
                        $accumulatedQuestions++;
                    }
                }
            }

            $questionIds = $finalQuestions->pluck('id')->toArray();
            // dd($finalQuestions);

            // ==================================


            TempSyncX14::create([
                'qids_json' => '{PID: ' . $paperGeneration->id . '} ' . json_encode($questionIds),
                'click_time' => Carbon::now(),
                'r_m_dindex_json' => 'Marks' . $accumulatedMarks . 'Need Questions' . $accumulatedQuestions . '-FOP-SUBJECTIVE',
                'program_id' => $paperGeneration->program_id,
                'course_id' => $paperGeneration->course_id,
                'faculty_id' => $paperGeneration->faculty_id,
                'offer_no' => $paperGeneration->offer_no,
                'click_id' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),


            ]);


            $paper = DB::table('qb_paper_questions_fop_subjectives')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
            $paper_questions = [];
            foreach ($questionIds as $pap) {
                $questions = DB::table('qb_questions_fop_subjectives')
                    ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fop_subjectives.id')
                    ->leftJoin('qb_images_fop_subjectives', 'qb_images_fop_subjectives.id', '=', 'qb_questions_fop_subjectives.image_id')
                    ->where('qb_questions_fop_subjectives.id', '=', $pap)
                    ->select(
                        'qb_questions_fop_subjectives.id as question_id',
                        'qb_questions_fop_subjectives.question as question_text',
                        'qb_questions_fop_subjectives.q_marks as question_marks',
                        'qb_questions_fop_subjectives.q_clo_column as question_q_clo_column',

                        'qb_images_fop_subjectives.id as image_id',
                        'qb_images_fop_subjectives.subjective_question_image_upload as image_name'
                    )
                    ->first();


                array_push($paper_questions, $questions);
            }

            //############ Permitir ver imagenes si falla ################################
            $contxt = stream_context_create([
                'ssl' => [
                    'verify_peer' => FALSE,
                    'verify_peer_name' => FALSE,
                    'allow_self_signed' => TRUE,
                ]
            ]);

            $user = Auth::user();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::setOptions([
                'isHTML5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                "isPhpEnabled" => true,
                'defaultFont' => 'JameelNooriNastaleeq'

            ]);
            $pdf->getDomPDF()->setHttpContext($contxt);
            //#################################################################################

            $pdf->setPaper('A4', 'Portraits')->loadView('qbank.papers.paper-fest.pdf-subjective.subjective-paper-pdf', ['offer_no_info' => $offer_no_info, 'paper_questions' => $paper_questions]);
            // return  view('qbank.papers.paper-fest.papers_examination_list_fop_subjective', ['offer_no_info' => $offer_no_info, 'paper_questions' => $paper_questions]);
            $fecha = date('d/m/Y');
            $path = "paper" . utf8_decode($getCombineName) . $fecha;

            Storage::disk('public')->put('paper/pdf-subject/' . $getCombineName . '.pdf', $pdf->output());

            return $pdf->stream("paper" . utf8_decode($getCombineName) . $fecha . ".pdf");
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function facultyOfPharmacySubjectivePaperDownloadUrdu(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;
        // dd( $emp_code,$id, $request->all());
        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            // If data exists

            $localIP = $_SERVER["REMOTE_ADDR"];
            $clientIP = $request->ip();
            $clientIP = gethostbyaddr($clientIP);

            // Combine name for the download file
            $paperGeneration = DB::table('qb_fop_paper_subjectives')->where('id', '=', $id)->first();
            $courseget = DB::table('courses')->where('course_id', '=', $paperGeneration->course_id)->first();
            $programget = DB::table('programs')->where('program_id', '=', $paperGeneration->program_id)->first();
            $facultyget = DB::table('faculties')->where('faculty_id', '=', $paperGeneration->faculty_id)->first();

            $getCombineName =
                ($programget->program_short_name ? $programget->program_short_name : '') . '-' .
                ($facultyget->faculty_short_name ? $facultyget->faculty_short_name : '') . '-' .
                ($paperGeneration->offer_no ? $paperGeneration->offer_no : '') . '-' .
                ($courseget->course_title ? $courseget->course_title : '');
            $datajsn = DB::table('all_offerings')->where('offer_no', $paperGeneration->offer_no)->get();

            $jsonData = $datajsn->toJson();
            $download_date = date('y-M-d H:i:s');

            // Log the download action
            $getCombineName = preg_replace('/[^A-Za-z0-9 ]/', '-', $getCombineName);

            $paper_detail = [
                'emp_id' => $emp_code,
                'course_title' => $id . '-' . $getCombineName . '-' . $jsonData,
                'uploaded_date' => $download_date,
                'page_name' => url()->current(),
                'paper_type' => 'Subjective Urdu BTN',
                'ip' => $localIP,
                'sys_name' => $clientIP,
                'action' => 'Download Subjective',
                'created_at' => Carbon::now()

            ];

            DB::table('online_paper_sub_log')->insert($paper_detail);
            $offer_no_info = DB::table('active_offerings')
                ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'active_offerings.course_id')
                ->where('active_offerings.offer_no', $paperGeneration->offer_no)
                ->first();

            // Get paper questions

            $paperTermQ = is_array($paperGeneration->paper_term_q)
                ? $paperGeneration->paper_term_q
                : json_decode($paperGeneration->paper_term_q, true);
            $paperTermQ = is_array($paperTermQ) ? $paperTermQ : [$paperTermQ];
            $paperDetailsRows = DB::table('qb_fop_paper_details_subjectives')
                ->where('qb_fest_paper_id', $paperGeneration->id)
                ->get();

            $totalQuestionsNeeded = $paperGeneration->total_question;
            $totalMarksAllowed = $paperGeneration->total_marks;

            $finalQuestions = collect();
            $accumulatedMarks = 0;
            $accumulatedQuestions = 0;

            // Loop all rows in paper details
            foreach ($paperDetailsRows as $paperDetails) {
                $topicIds = json_decode($paperDetails->fop_topic_ids); // eg: ["924", "925", "927"]
                $topicWiseCounts = json_decode($paperDetails->fop_topic_wise_number_of_questions); // eg: ["2", "2", "2"]

                foreach ($topicIds as $index => $topicId) {
                    // Remaining questions needed from total allowed
                    $remainingQuestionsAllowed = $totalQuestionsNeeded - $accumulatedQuestions;

                    if ($remainingQuestionsAllowed <= 0) {
                        break 2; // Break both loops if total questions reached
                    }

                    $requiredCount = min($remainingQuestionsAllowed, $topicWiseCounts[$index]);

                    // Get questions for this topic
                    // $questions = DB::table('qb_questions_fop_subjectives')
                    //     ->where('topic_name', $topicId) // ya topic_id agar aapka db me aisa hai toh
                    //     ->where('program_id', $paperGeneration->program_id)
                    //     ->where('course_id', $paperGeneration->course_id)
                    //     ->where('faculty_id', $paperGeneration->faculty_id)
                    //     ->inRandomOrder()
                    //     ->limit($requiredCount)
                    //     ->get();


                    $query = DB::table('qb_questions_fop_subjectives')
                        ->where('topic_name', $topicId) // ya topic_id agar aapka db me aisa hai toh
                        ->where('program_id', $paperGeneration->program_id)
                        ->where('course_id', $paperGeneration->course_id)
                        ->where('faculty_id', $paperGeneration->faculty_id)
                        ->whereNotIn('id', $finalQuestions->pluck('id')->toArray());

                    if (!is_null($paperGeneration->paper_term_q)) {
                        // Yahan assume kar rahe hain ki ye ek array hai
                        $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                        // $query->whereIn('q_type_term', is_array($paperGeneration->paper_term_q) ? $paperGeneration->paper_term_q : [$paperGeneration->paper_term_q]);
                    }

                    $questions = $query
                        ->inRandomOrder()
                        ->limit($requiredCount)
                        ->get();


                    foreach ($questions as $q) {
                        if (($accumulatedMarks + $q->q_marks) <= $totalMarksAllowed && $accumulatedQuestions < $totalQuestionsNeeded) {
                            $finalQuestions->push($q);
                            $accumulatedMarks += $q->q_marks;
                            $accumulatedQuestions++;
                        }
                    }

                    if ($accumulatedMarks >= $totalMarksAllowed || $accumulatedQuestions >= $totalQuestionsNeeded) {
                        break 2; // Done selecting questions
                    }
                }
            }

            // Agar abhi bhi questions ya marks baki hain to baki topics se extra questions le lo
            if ($accumulatedQuestions < $totalQuestionsNeeded && $accumulatedMarks < $totalMarksAllowed) {
                $remainingCount = $totalQuestionsNeeded - $accumulatedQuestions;

                // Collect all topic ids from all rows for fallback
                $allTopicIds = [];

                foreach ($paperDetailsRows as $pd) {
                    $ids = json_decode($pd->fop_topic_ids);
                    if (is_array($ids)) {
                        $allTopicIds = array_merge($allTopicIds, $ids);
                    }
                }

                $allTopicIds = array_unique($allTopicIds);

                // $remainingQuestions = DB::table('qb_questions_fop_subjectives')
                //     ->whereIn('topic_name', $allTopicIds)
                //     ->where('program_id', $paperGeneration->program_id)
                //     ->where('course_id', $paperGeneration->course_id)
                //     ->where('faculty_id', $paperGeneration->faculty_id)
                //     ->whereNotIn('id', $finalQuestions->pluck('id')->toArray())
                //     ->whereIn('paper_term_q', $paperGeneration->paper_term_q)
                //     ->inRandomOrder()
                //     ->limit($remainingCount)
                //     ->get();

                $query = DB::table('qb_questions_fop_subjectives')
                    ->whereIn('topic_name', $allTopicIds)
                    ->where('program_id', $paperGeneration->program_id)
                    ->where('course_id', $paperGeneration->course_id)
                    ->where('faculty_id', $paperGeneration->faculty_id)
                    ->whereNotIn('id', $finalQuestions->pluck('id')->toArray());

                if (!is_null($paperGeneration->paper_term_q)) {
                    // Yahan assume kar rahe hain ki ye ek array hai
                    $query->whereIn('Q_TYPE_TERM', $paperTermQ);
                    // $query->whereIn('q_type_term', is_array($paperGeneration->paper_term_q) ? $paperGeneration->paper_term_q : [$paperGeneration->paper_term_q]);
                }

                $remainingQuestions = $query
                    ->inRandomOrder()
                    ->limit($remainingCount)
                    ->get();


                foreach ($remainingQuestions as $q) {
                    if (($accumulatedMarks + $q->q_marks) <= $totalMarksAllowed && $accumulatedQuestions < $totalQuestionsNeeded) {
                        $finalQuestions->push($q);
                        $accumulatedMarks += $q->q_marks;
                        $accumulatedQuestions++;
                    }
                }
            }

            $questionIds = $finalQuestions->pluck('id')->toArray();
            // dd($questionIds);

            // ==================================


            TempSyncX14::create([
                'qids_json' => '{PID: ' . $paperGeneration->id . '} ' . json_encode($questionIds),
                'click_time' => Carbon::now(),
                'r_m_dindex_json' => 'Marks' . $accumulatedMarks . 'Need Questions' . $accumulatedQuestions . '-FOP-SUBJECTIVE',
                'program_id' => $paperGeneration->program_id,
                'course_id' => $paperGeneration->course_id,
                'faculty_id' => $paperGeneration->faculty_id,
                'offer_no' => $paperGeneration->offer_no,
                'click_id' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),


            ]);


            // ==================================

            // Get paper questions
            $paper = DB::table('qb_paper_questions_fop_subjectives')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
            $paper_questions = [];
            foreach ($questionIds as $pap) {
                $questions = DB::table('qb_questions_fop_subjectives')
                    ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fop_subjectives.id')
                    ->leftJoin('qb_images_fop_subjectives', 'qb_images_fop_subjectives.id', '=', 'qb_questions_fop_subjectives.image_id')
                    ->where('qb_questions_fop_subjectives.id', '=', $pap)
                    ->select(
                        'qb_questions_fop_subjectives.id as question_id',
                        'qb_questions_fop_subjectives.question as question_text',
                        'qb_questions_fop_subjectives.q_marks as question_marks',
                        'qb_questions_fop_subjectives.q_clo_column as question_q_clo_column',

                        'qb_images_fop_subjectives.id as image_id',
                        'qb_images_fop_subjectives.subjective_question_image_upload as image_name'
                    )
                    ->first();

                array_push($paper_questions, $questions);
            }

            return view('qbank.papers.paper-fest.pdf-subjective.subjective-paper-pdf-Urdu', ['offer_no_info' => $offer_no_info, 'paper_questions' => $paper_questions]);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    // subjective paper end

    // ====================  fest paper create start

    function festPaperList($offer_no)
    {
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;

        if ($switch_On_Or_Off) {

            $offer_no = base64_decode($offer_no);
            // dd($offer_no);
            // $getOffer_no_with_info = DB::table('qb_fest_paper')
            //     ->select(
            //         'qb_fest_paper.*',
            //         'programs.program_short_name as programs_program_short_name',
            //         'courses.course_id as courses_course_id',
            //         'courses.course_code as courses_course_code',
            //         'courses.course_title as courses_course_title',
            //         'faculties.faculty_short_name as faculties_faculty_short_name',
            //         'active_offerings.offer_type as active_offerings_offer_type'
            //     )
            //     ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
            //     ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
            //     ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
            //     ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
            //     // ->whereIn('qb_fest_paper.faculty_id', [2, 1, 6])
            //     ->where(function ($query) {
            //         $query->whereIn('qb_fest_paper.faculty_id', [2, 1, 6])
            //             ->orWhere(function ($query) {
            //                 $query->where('qb_fest_paper.faculty_id', 5)
            //                     ->where('qb_fest_paper.program_id', 15);
            //             });
            //     })
            //     ->where('qb_fest_paper.offer_no', $offer_no)
            //     ->distinct('qb_fest_paper.id')
            //     ->get();

            $getOffer_no_with_info = DB::table('qb_fest_paper')
                ->select(
                    'qb_fest_paper.id',
                    'qb_fest_paper.user_id',
                    'qb_fest_paper.program_id',
                    'qb_fest_paper.faculty_id',
                    'qb_fest_paper.course_id',
                    'qb_fest_paper.clo',
                    'qb_fest_paper.offer_no',
                    'qb_fest_paper.offer_type',
                    'qb_fest_paper.status',
                    'qb_fest_paper.updated_by',
                    'qb_fest_paper.topic_name',
                    'qb_fest_paper.book_reference',
                    'qb_fest_paper.total_question',
                    'qb_fest_paper.clo_per_question_count',
                    'qb_fest_paper.clo_per_question_marks',
                    'qb_fest_paper.total_marks',
                    'qb_fest_paper.created_at',
                    'qb_fest_paper.updated_at',
                    'qb_fest_paper.number_of_questions',
                    'qb_fest_paper.paper_time',
                    'qb_fest_paper.per_question_marks',
                    'qb_fest_paper.paper_term',
                    'qb_fest_paper.paper_count',
                    'qb_fest_paper.q_view_status',
                    DB::raw("LISTAGG(programs.program_short_name, ', ') WITHIN GROUP (ORDER BY programs.program_short_name) as programs_program_short_name"),
                    DB::raw("LISTAGG(courses.course_code, ', ') WITHIN GROUP (ORDER BY courses.course_code) as courses_course_code"),
                    DB::raw("LISTAGG(courses.course_title, ', ') WITHIN GROUP (ORDER BY courses.course_title) as courses_course_title"),
                    DB::raw("LISTAGG(faculties.faculty_short_name, ', ') WITHIN GROUP (ORDER BY faculties.faculty_short_name) as faculties_faculty_short_name"),
                    DB::raw("LISTAGG(active_offerings.offer_type, ', ') WITHIN GROUP (ORDER BY active_offerings.offer_type) as active_offerings_offer_type")
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT program_short_name, program_id FROM programs) programs'),
                    'programs.program_id',
                    '=',
                    'qb_fest_paper.program_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT course_code, course_id, course_title FROM courses) courses'),
                    'courses.course_id',
                    '=',
                    'qb_fest_paper.course_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT faculty_short_name, faculty_id FROM faculties) faculties'),
                    'faculties.faculty_id',
                    '=',
                    'qb_fest_paper.faculty_id'
                )
                ->leftJoin(
                    DB::raw('(SELECT DISTINCT offer_type, course_id FROM active_offerings) active_offerings'),
                    'active_offerings.course_id',
                    '=',
                    'qb_fest_paper.course_id'
                )
                ->where(function ($query) {
                    $query->whereIn('qb_fest_paper.faculty_id', [2, 1, 6, 7, 3, 5])
                        ->orWhere(function ($query) {
                            $query->where('qb_fest_paper.faculty_id', 5)
                                ->where('qb_fest_paper.program_id', 15);
                        });
                })
                ->where('qb_fest_paper.offer_no', $offer_no)
                ->groupBy(
                    'qb_fest_paper.id',
                    'qb_fest_paper.user_id',
                    'qb_fest_paper.program_id',
                    'qb_fest_paper.faculty_id',
                    'qb_fest_paper.course_id',
                    'qb_fest_paper.clo',
                    'qb_fest_paper.offer_no',
                    'qb_fest_paper.offer_type',
                    'qb_fest_paper.status',
                    'qb_fest_paper.updated_by',
                    'qb_fest_paper.topic_name',
                    'qb_fest_paper.book_reference',
                    'qb_fest_paper.total_question',
                    'qb_fest_paper.clo_per_question_count',
                    'qb_fest_paper.clo_per_question_marks',
                    'qb_fest_paper.total_marks',
                    'qb_fest_paper.created_at',
                    'qb_fest_paper.updated_at',
                    'qb_fest_paper.number_of_questions',
                    'qb_fest_paper.paper_time',
                    'qb_fest_paper.per_question_marks',
                    'qb_fest_paper.paper_term',
                    'qb_fest_paper.paper_count',
                    'qb_fest_paper.q_view_status'
                ) // Grouping by offer_no to ensure proper grouping for aggregation
                ->get();

            return view('qbank.papers.paper-fest.papers_list_fest', ['getOffer_no_with_info' => $getOffer_no_with_info, 'offer_no' => $offer_no]);
        } else {
            return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }

    function festPaperCreate($offer_no)
    {
        $offer_no = base64_decode($offer_no);
        $result_mid = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'MID TERM')
            ->first();

        $result_final = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'FINAL TERM')
            ->first();
        $result_Annual = DB::table('qb_questions_fest')
            ->selectRaw("
            COUNT(*) AS over_all_total_count,
           COUNT(CASE WHEN Status = 'New' THEN 1 END) AS status_new_count,
            COUNT(CASE WHEN Status = 'Reverted' THEN 1 END) AS status_reverted_count,
            COUNT(CASE WHEN Status = 'Approved' THEN 1 END) AS status_approved_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Hard' THEN 1 END) AS hard_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Easy' THEN 1 END) AS easy_count,
            COUNT(CASE WHEN DIFFICULTY_INDEX = 'Moderate' THEN 1 END) AS moderate_count,
            COUNT(CASE WHEN status = 'New' THEN 1 END) +
            COUNT(CASE WHEN status = 'Reverted' THEN 1 END) +
            COUNT(CASE WHEN status = 'Approved' THEN 1 END) AS total_count
        ")
            ->where('offer_no', $offer_no)
            ->where('q_type_term', 'ANNUAL')
            ->first();

        $result_CLO_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();
        $result_CLO_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'q_clo_column', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('q_clo_column', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'q_clo_column')
            ->get();

        $result_topic_name_count_final = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'FINAL TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();
        $result_topic_name_count_mid = DB::table('qb_questions_fest')
            ->select('offer_no', 'topic_name', DB::raw('COUNT(*) as count'))
            ->where('offer_no', $offer_no) // Yahan '61218' offer_no ke liye filter apply ho raha hai
            ->where('topic_name', '<>', null)
            ->where('q_type_term', 'MID TERM')
            ->groupBy('offer_no', 'topic_name')
            ->get();

        $paperCount = DB::table('qb_fest_paper')->where('qb_fest_paper.offer_no', $offer_no)->count();

        $paperCountforDental = DB::table('qb_fest_paper')->where('qb_fest_paper.offer_no', $offer_no)->where('program_id', '15')->count();

        $activeOffering_info = DB::table('active_offerings')->where(['offer_no' => $offer_no])->first();
        $dental_pluck_topicIds = DB::table('qb_questions_fest')->where(['program_id' => $activeOffering_info->program_id, 'course_id' => $activeOffering_info->course_id])->groupBy('topic_name')->pluck('topic_name');

        if ($paperCountforDental > 0) {
            return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again! ');
        }

        if ($paperCount > 1) {
            return redirect()->back()->with('success', 'Paper has already been created. You cannot setup it again! ');
        } else {
            $emp_id = auth()->user()->emp_id ?? '';

            $program_ids = DB::table('active_offerings')->where(['emp_id' => $emp_id, 'offer_no' => $offer_no])->pluck('program_id');

            $get_dental_topics = DB::table('qb_dental_course_with_topics')
                ->leftjoin('courses', 'courses.course_id', '=', 'qb_dental_course_with_topics.course_id')
                ->select(
                    'qb_dental_course_with_topics.id as topic_id',
                    'qb_dental_course_with_topics.course_code as topic_course_code',
                    'qb_dental_course_with_topics.topic_name',
                    'qb_dental_course_with_topics.course_id as topic_course_id',
                    'courses.course_title'
                )
                ->whereIn('id', $dental_pluck_topicIds)
                ->where('qb_dental_course_with_topics.program_id', '15')
                ->distinct()
                ->get();

            $program_by_ob_implement_n_or_y = DB::table('programs')->select('obe_implementation')->where('program_id', $program_ids[0])->first();

            $program_by_ob_implement_n_or_y = isset($program_by_ob_implement_n_or_y->obe_implementation) ? $program_by_ob_implement_n_or_y->obe_implementation : null;

            return view('qbank.papers.paper-fest.create_paper_fest', ['offer_no' => $offer_no, 'program_by_ob_implement_n_or_y' => $program_by_ob_implement_n_or_y, 'result_mid' => $result_mid, 'result_CLO_count_mid' => $result_CLO_count_mid, 'result_topic_name_count_mid' => $result_topic_name_count_mid, 'result_final' => $result_final, 'result_CLO_count_final' => $result_CLO_count_final, 'result_topic_name_count_final' => $result_topic_name_count_final, 'get_dental_topics' => $get_dental_topics, 'result_Annual' => $result_Annual]);
        }
    }

    function festPaperCreatePost(Request $request)
    {

        // dd($request->all());
        $selectedTerm = $request->selectedTerm == 'final' ? 'FINAL TERM' : ($request->selectedTerm == 'mid' ? 'MID TERM' : null);
        $inputQuestionCount = array_sum($request->clo_row_total_marks);
        // dd($inputQuestionCount);
        $offer_nodecode = base64_decode($request->offer_no) ?? '';

        $get_course_id_by_offer_no = DB::table('active_offerings')
            ->where('active_offerings.offer_no', $offer_nodecode)
            ->first();
        $getprojectIDId = $get_course_id_by_offer_no->project_id;

        $inputTotalMarks = array_sum($request->clo_row_total_marks); // user ka diya total marks
        $requiredMarks = round($inputTotalMarks * 2.5); // required Q-Bank marks

        // Ab Q-Bank ke total marks nikalo
        $totalAvailableMarks = DB::table('qb_questions_fest')
            ->where('program_id', $get_course_id_by_offer_no->program_id)
            ->where('faculty_id', $get_course_id_by_offer_no->faculty_id)
            ->where('course_id', $get_course_id_by_offer_no->course_id)
            ->where('q_type_term', $selectedTerm)
            ->whereIn('status', ['Approved', 'New'])
            ->when($getprojectIDId, function ($query) use ($getprojectIDId) {
                return $query->where('project_id', $getprojectIDId);
            })
            ->sum('q_marks'); // yeh total marks hain

        // Check karo
        if ($requiredMarks > $totalAvailableMarks) {
            return response()->json([
                'error' => "<div class='alert alert-danger'>
            <b>Attention:</b> You entered <b>{$inputTotalMarks}</b> marks worth of questions, but the system requires at least <b>{$requiredMarks}</b> marks (2.5× your input) in the Q-Bank for this course.
        </div>"
            ], 422);
        }



        // $numberofQuestionCount = DB::table('qb_questions_fest')
        //     ->where('program_id', $get_course_id_by_offer_no->program_id)
        //     ->where('faculty_id', $get_course_id_by_offer_no->faculty_id)
        //     ->where('course_id', $get_course_id_by_offer_no->course_id)
        //     ->where('q_type_term', $selectedTerm)
        //     ->whereIn('status', ['Approved', 'New'])
        //     ->when($getprojectIDId, function ($query) use ($getprojectIDId) {
        //         return $query->where('project_id', $getprojectIDId);
        //     })
        //     ->count();
        // // dd($numberofQuestionCount);

        // $logicQuestionRequired = 2.5;
        // // $logicQuestionRequired = $get_course_id_by_offer_no->faculty_id == 7 ? 1.4 : 2.5;
        // $countQuestionTrue = (($inputQuestionCount * $logicQuestionRequired) < $numberofQuestionCount) ? true : false;
        // // if ($get_course_id_by_offer_no->program_id == "15" || $get_course_id_by_offer_no->faculty_id == "5") {
        // //     $countQuestionTrue = true;
        // // }
        // // dd($countQuestionTrue);

        // // $countQuestionTrue = true  ;

        // if (!$countQuestionTrue) {
        //     $requiredQuestions = round($inputQuestionCount * 2.5) + 1; // Minimum required

        //     return response()->json([


        //         'error' => "<div style='color: red;' class='alert alert-danger'><b>Attention:</b> You entered $inputQuestionCount questions, but you need at least $requiredQuestions questions, which is two and a half times (2.5) your input, in the Q-Bank for this Course.</div>",



        //     ], 422);
        // } else {

        // Check if both "mid_Term" and "final_term" exist in the array
        // dd('stop');
        $termTypeArray = $request->input('term_type', []); // Get term types
        // Get offer code
        // dd( $termTypeArray,$termTypeArray2);

        // Initialize flags for mid and final term
        $hasMidTerm = in_array("mid_Term", $termTypeArray);
        $hasFinalTerm = in_array("final_term", $termTypeArray);

        // Check counts for existing papers
        $midTermCount = $hasMidTerm ? DB::table('qb_fest_paper')
            ->where('offer_no', $offer_nodecode)
            ->where('PAPER_TERM', 'MID TERM')
            ->count() : 0;

        $finalTermCount = $hasFinalTerm ? DB::table('qb_fest_paper')
            ->where('offer_no', $offer_nodecode)
            ->where('PAPER_TERM', 'FINAL TERM')
            ->count() : 0;
        // Fetch 'term_type' from request
        // dd( $finalTermCount,  $midTermCount);
        // Convert term_type values using mapping array
        $paperCountforDental = DB::table('qb_fest_paper')->where('qb_fest_paper.offer_no', $offer_nodecode)->where('program_id', '15')->count();
        if ($paperCountforDental > 0) {
            return response()->json([
                'error' => " Papers have already been created. You cannot set them up again!",
            ], 422);
        }

        if ($selectedTerm && $midTermCount > 0 && $finalTermCount > 0) {
            return response()->json([
                'error' => "Both 'mid_Term' and 'final term' papers have already been created. You cannot set them up again!",
            ], 422);
        } elseif ($request->selectedTerm == 'mid' && $midTermCount > 0) {

            return response()->json([
                'error' => "You have already set up the 'Mid Term' paper. You cannot set it up again!!",
            ], 422);
        } elseif ($request->selectedTerm == 'final' && $finalTermCount > 0) {
            return response()->json([
                'error' => "You have already set up the 'Final Term' paper. You cannot set it up again!!!",
            ], 422);
        } else {

            $checkPaperExist = DB::table('qb_fest_paper')
                ->where('offer_no', $offer_nodecode)
                ->where('PAPER_TERM', $selectedTerm)
                ->where('paper_count', 1)
                ->exists();

            if ($checkPaperExist) {
                return response()->json([
                    'error' => "You have already set up the " . $selectedTerm . " paper. You cannot set it up again!!!!",
                ], 422);
            } else {

                // Paper does not exist or paper_count is not 1
                if ($request->input('program_by_ob_implement_n_or_y') == "N") {
                    $cloCodes = $request->input('clo') ?? null; // CLO codes
                    $topic_dental = $request->input('topic') ?? null; // dental topic codes
                    $paper_time = $request->input('paper_time'); // CLO codes
                    $mark1 = $request->input('mark_1'); // Mark 1
                    $mark2 = $request->input('mark_2'); // Mark 2
                    $mark3 = $request->input('mark_3'); // Mark 3
                    $cloRowTotalMarks = $request->input('clo_row_total_marks'); // Total marks for each row (if available)

                    // Fetch offer_no info
                    $offer_no_info = DB::table('active_offerings')
                        ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                        ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                        ->where('active_offerings.offer_no', $offer_nodecode)
                        ->first();

                    // Prepare paper data
                    $paperArray = [
                        'user_id' => Auth::user()->emp_id,
                        'program_id' => $offer_no_info->program_id,
                        'faculty_id' => $offer_no_info->faculty_id,
                        'course_id' => $offer_no_info->course_id,
                        'offer_no' => $offer_no_info->offer_no,
                        'offer_type' => $offer_no_info->offer_type,
                        'total_marks' => $request->cloTotalQuestions,
                        'paper_time' => $request->paper_time,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'paper_term' => $offer_no_info->program_id == '15' ? 'ANNUAL' : $selectedTerm,
                        'paper_count' => 1
                    ];

                    DB::transaction(function () use ($paperArray, $cloCodes, $termTypeArray, $topic_dental, $mark1, $mark2, $mark3, $cloRowTotalMarks, $offer_no_info) {
                        // Insert into qb_fest_paper and get the ID
                        $qb_fest_paper_id = DB::table('qb_fest_paper')->insertGetId($paperArray);

                        if (!$qb_fest_paper_id) {
                            throw new \Exception('Failed to create fest paper.');
                        }

                        foreach ($mark1 as $index => $clo) {
                            $data = [
                                'clo' => $offer_no_info->program_id == '15' ? $topic_dental[$index] : $clo,
                                'qb_fest_paper_id' => $qb_fest_paper_id,
                                'difficulty_index_1' => 'Hard',
                                'q_mark_1' => $mark1[$index] ?? null,
                                'difficulty_index_2' => 'Moderate',
                                'q_mark_2' => $mark2[$index] ?? null,
                                'difficulty_index_3' => 'Easy',
                                'q_mark_3' => $mark3[$index] ?? null,
                                'clo_row_total_marks' => $cloRowTotalMarks[$index] ?? null,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                                'row_selected_term' => $termTypeArray[$index] ?? null,

                            ];

                            $fest_paper_detail_id = DB::table('qb_fest_paper_details')->insertGetId($data);

                            // Retrieve questions for each difficulty level
                            // dd($termTypeArray[$index]);
                            $this->assignQuestionsByDifficultyNonObe($termTypeArray[$index] ?? [], $qb_fest_paper_id, $topic_dental[$index] ?? [], $fest_paper_detail_id, 'Hard', $mark1[$index] ?? 0, $clo, $offer_no_info);
                            $this->assignQuestionsByDifficultyNonObe($termTypeArray[$index] ?? [], $qb_fest_paper_id, $topic_dental[$index] ?? [], $fest_paper_detail_id, 'Moderate', $mark2[$index] ?? 0, $clo, $offer_no_info);
                            $this->assignQuestionsByDifficultyNonObe($termTypeArray[$index] ?? [], $qb_fest_paper_id, $topic_dental[$index] ?? [], $fest_paper_detail_id, 'Easy', $mark3[$index] ?? 0, $clo, $offer_no_info);
                        }
                    });

                    return response()->json(['message' => 'Paper created successfully', 'offer_no' => $request->offer_no]);
                } else {

                    // Get data arrays from request
                    $cloCodes = $request->input('clo'); // CLO codes
                    $paper_time = $request->input('paper_time'); // CLO codes
                    $mark1 = $request->input('mark_1'); // Mark 1
                    $mark2 = $request->input('mark_2'); // Mark 2
                    $mark3 = $request->input('mark_3'); // Mark 3
                    $cloRowTotalMarks = $request->input('clo_row_total_marks'); // Total marks for each row (if available)

                    // Fetch offer_no info
                    $offer_no_info = DB::table('active_offerings')
                        ->leftJoin('programs', 'programs.program_id', '=', 'active_offerings.program_id')
                        ->leftJoin('faculties', 'faculties.faculty_id', '=', 'active_offerings.faculty_id')
                        ->where('active_offerings.offer_no', $offer_nodecode)
                        ->first();

                    // Prepare paper data
                    $paperArray = [
                        'user_id' => Auth::user()->emp_id,
                        'program_id' => $offer_no_info->program_id,
                        'faculty_id' => $offer_no_info->faculty_id,
                        'course_id' => $offer_no_info->course_id,
                        'offer_no' => $offer_no_info->offer_no,
                        'offer_type' => $offer_no_info->offer_type,
                        'total_marks' => $request->cloTotalQuestions,
                        'paper_time' => $request->paper_time,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'paper_term' => $selectedTerm,
                        'paper_count' => 1,
                    ];

                    DB::transaction(function () use ($paperArray, $termTypeArray, $cloCodes, $mark1, $mark2, $mark3, $cloRowTotalMarks, $offer_no_info) {
                        // Insert into qb_fest_paper and get the ID
                        $qb_fest_paper_id = DB::table('qb_fest_paper')->insertGetId($paperArray);

                        if (!$qb_fest_paper_id) {
                            throw new \Exception('Failed to create fest paper.');
                        }

                        foreach ($cloCodes as $index => $clo) {
                            $data = [
                                'clo' => $clo,
                                'qb_fest_paper_id' => $qb_fest_paper_id,
                                'difficulty_index_1' => 'Hard',
                                'q_mark_1' => $mark1[$index] ?? null,
                                'difficulty_index_2' => 'Moderate',
                                'q_mark_2' => $mark2[$index] ?? null,
                                'difficulty_index_3' => 'Easy',
                                'q_mark_3' => $mark3[$index] ?? null,
                                'clo_row_total_marks' => $cloRowTotalMarks[$index] ?? null,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                                'row_selected_term' => $termTypeArray[$index] ?? null,
                            ];

                            $fest_paper_detail_id = DB::table('qb_fest_paper_details')->insertGetId($data);

                            // Retrieve questions for each difficulty level
                            $this->assignQuestionsByDifficulty($termTypeArray[$index], $qb_fest_paper_id, $fest_paper_detail_id, 'Hard', $mark1[$index] ?? 0, $clo, $offer_no_info);
                            $this->assignQuestionsByDifficulty($termTypeArray[$index], $qb_fest_paper_id, $fest_paper_detail_id, 'Moderate', $mark2[$index] ?? 0, $clo, $offer_no_info);
                            $this->assignQuestionsByDifficulty($termTypeArray[$index], $qb_fest_paper_id, $fest_paper_detail_id, 'Easy', $mark3[$index] ?? 0, $clo, $offer_no_info);
                        }
                    });

                    return response()->json(['message' => 'Paper created successfully', 'offer_no' => $request->offer_no]);
                    // }
                }
            }
        }
    }

    private function assignQuestionsByDifficulty($termTypeArray, $qb_fest_paper_id, $fest_paper_detail_id, $difficulty, $requiredMarks, $clo, $offer_no_info)
    {
        $rowTermSelectedOption = $termTypeArray == 'final_term' ? 'FINAL TERM' : ($termTypeArray == 'mid_Term' ? 'MID TERM' : null);
        $getqbFaculty =  QBSAFACULTIESWIES::where('status', '1')->get();
        $paperGeneration = DB::table('qb_fest_paper')->where('id', '=', $qb_fest_paper_id)->first();


        $selectedQuestions = DB::table('qb_questions_fest')
            ->where('program_id', $offer_no_info->program_id)
            // ->where('offer_no', $offer_no_info->offer_no)
            ->where('faculty_id', $offer_no_info->faculty_id)
            ->where('course_id', $offer_no_info->course_id)
            ->where('difficulty_index', $difficulty)
            ->where('q_clo_column', $clo)
            ->where('q_type_term', $rowTermSelectedOption)
            ->whereIn('status', ['Approved', 'New'])
            ->when($getqbFaculty->pluck('faculty_ids')->contains($paperGeneration->faculty_id), function ($query) use ($offer_no_info) {
                $query->where('project_id', $offer_no_info->project_id);
            })
            ->inRandomOrder() // Shuffle results to get random order
            ->get();

        $totalMarks = 0;
        $selectedQuestionIds = [];

        foreach ($selectedQuestions as $question) {
            if ($totalMarks >= $requiredMarks)
                break;

            // Skip already selected questions to avoid duplication
            if (in_array($question->id, $selectedQuestionIds)) {
                continue;
            }

            DB::table('qb_paper_questions_fest')->insert([
                'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                'qb_fest_paper_id' => $qb_fest_paper_id,
                'qb_questions_fest_id' => $question->id,
                'program_id' => $offer_no_info->program_id,
                'faculty_id' => $offer_no_info->faculty_id,
                'course_id' => $offer_no_info->course_id,
                'clo' => $clo ?? '',
                'offer_no' => $offer_no_info->offer_no,
                'topic_name' => $question->topic_name ?? '',
                'book_reference' => $question->book_reference ?? '',
                'difficulty_index' => $question->difficulty_index ?? '',
                'coginitive_level' => $question->coginitive_level ?? '',
                'importance' => $question->importance,
                'same_question_marks' => $question->q_marks ?? '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // Add the marks and store the question ID to prevent duplication
            $totalMarks += $question->q_marks;
            $selectedQuestionIds[] = $question->id;
        }
    }

    private function assignQuestionsByDifficultyNonObe($termTypeArray, $qb_fest_paper_id, $topic_dental, $fest_paper_detail_id, $difficulty, $requiredMarks, $clo, $offer_no_info)
    {
        // dd($termTypeArray, $qb_fest_paper_id,$topic_dental,  $fest_paper_detail_id, $difficulty, $requiredMarks, $clo, $offer_no_info);
        // $rowTermSelectedOption = $termTypeArray == 'final_term' ? 'FINAL TERM' : ($termTypeArray == 'mid_Term' ? 'MID TERM' : null);
        $rowTermSelectedOption = ($offer_no_info->program_id == '15') ? 'ANNUAL' : ($termTypeArray == 'final_term' ? 'FINAL TERM' : ($termTypeArray == 'mid_Term' ? 'MID TERM' : null));
        $getqbFaculty =  QBSAFACULTIESWIES::where('status', '1')->get();
        $paperGeneration = DB::table('qb_fest_paper')->where('id', '=', $qb_fest_paper_id)->first();


        // Fetch questions with required criteria, shuffle them to ensure randomness
        $selectedQuestions = DB::table('qb_questions_fest')
            ->where('program_id', $offer_no_info->program_id)
            // ->where('offer_no', $offer_no_info->offer_no)
            ->where('faculty_id', $offer_no_info->faculty_id)
            ->where('course_id', $offer_no_info->course_id)
            ->where('difficulty_index', $difficulty)
            ->where('q_type_term', $rowTermSelectedOption)
            ->whereIn('status', ['Approved', 'New'])
            ->when($offer_no_info->program_id == '15', function ($query) use ($topic_dental) {
                return $query->where('topic_name', $topic_dental);
            })
            ->when($getqbFaculty->pluck('faculty_ids')->contains($paperGeneration->faculty_id), function ($query) use ($offer_no_info) {
                $query->where('project_id', $offer_no_info->project_id);
            })
            ->inRandomOrder() // Shuffle results to get random order
            ->get();

        $totalMarks = 0;
        $selectedQuestionIds = [];

        foreach ($selectedQuestions as $question) {
            if ($totalMarks >= $requiredMarks)
                break;

            // Skip already selected questions to avoid duplication
            if (in_array($question->id, $selectedQuestionIds)) {
                continue;
            }

            DB::table('qb_paper_questions_fest')->insert([
                'qb_fest_paper_detail_id' => $fest_paper_detail_id,
                'qb_fest_paper_id' => $qb_fest_paper_id,
                'qb_questions_fest_id' => $question->id,
                'program_id' => $offer_no_info->program_id,
                'faculty_id' => $offer_no_info->faculty_id,
                'course_id' => $offer_no_info->course_id,
                'clo' => $clo ?? '',
                'offer_no' => $offer_no_info->offer_no,
                'topic_name' => $question->topic_name ?? '',
                'book_reference' => $question->book_reference ?? '',
                'difficulty_index' => $question->difficulty_index ?? '',
                'coginitive_level' => $question->coginitive_level ?? '',
                'importance' => $question->importance,
                'same_question_marks' => $question->q_marks ?? '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            // Add the marks and store the question ID to prevent duplication
            $totalMarks += $question->q_marks;
            $selectedQuestionIds[] = $question->id;
        }
    }

    public function festPaperDownload(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;
        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $localIP = $_SERVER["REMOTE_ADDR"];
            $clientIP = $request->ip();
            $clientIP = gethostbyaddr($clientIP);

            // Combine name for the download file
            $paperGeneration = DB::table('qb_fest_paper')->where('id', '=', $id)->first();
            $courseget = DB::table('courses')->where('course_id', '=', $paperGeneration->course_id)->first();
            $programget = DB::table('programs')->where('program_id', '=', $paperGeneration->program_id)->first();
            $facultyget = DB::table('faculties')->where('faculty_id', '=', $paperGeneration->faculty_id)->first();

            $getCombineName =
                ($programget->program_short_name ? $programget->program_short_name : '') . '-' .
                ($facultyget->faculty_short_name ? $facultyget->faculty_short_name : '') . '-' .
                ($paperGeneration->offer_no ? $paperGeneration->offer_no : '') . '-' .
                ($courseget->course_title ? $courseget->course_title : '');
            $datajsn = DB::table('all_offerings')->where('offer_no', $paperGeneration->offer_no)->get();
            $jsonData = $datajsn->toJson();
            $download_date = date('y-M-d H:i:s');

            // Log the download action
            $getCombineName = preg_replace('/[^A-Za-z0-9 ]/', '-', $getCombineName);

            $paper_detail = [
                'emp_id' => $emp_code,
                'course_title' => $id . '-' . $getCombineName . '-' . $jsonData,
                'uploaded_date' => $download_date,
                'page_name' => url()->current(),
                'paper_type' => 'objective',
                'ip' => $localIP,
                'sys_name' => $clientIP,
                'action' => 'Download',
                'created_at' => Carbon::now()
            ];

            DB::table('online_paper_sub_log')->insert($paper_detail);

            // Get paper questions
            // Get paper questions
            $secret = DB::table('safaculty_eds')->where('faculty_id', $paperGeneration->faculty_id)->where('status', '1')->first();

            $facultySecret = isset($secret) ? $secret->faculty_no : 100000;
            // $paper = DB::table('qb_paper_questions_fest')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
            $paperDetails = DB::table('qb_fest_paper_details')->where('qb_fest_paper_id', $paperGeneration->id)->get();

            $getqbFaculty = QBSAFACULTIESWIES::where('status', '1')->get();



            // dd($paperDetails);

            $finalSelectedQuestions = collect();
            $allowedClos = collect(range(1, 12))->map(function ($i) {
                return 'CLO-' . $i;
            })->toArray();
            foreach ($paperDetails as $detail) {
                // $clo = $detail->clo;

                $clo = in_array($detail->clo, $allowedClos) ? $detail->clo : null;
                $termType = null;

                if ($detail->row_selected_term == 'final_term') {
                    $termType = 'FINAL TERM';
                } elseif ($detail->row_selected_term == 'mid_Term') {
                    $termType = 'MID TERM';
                }
                // dd($termType);
                // Required total marks for each difficulty
                $requiredMarks = [
                    $detail->difficulty_index_1 => (float) $detail->q_mark_1,
                    $detail->difficulty_index_2 => (float) $detail->q_mark_2,
                    $detail->difficulty_index_3 => (float) $detail->q_mark_3,
                ];

                // dd( $requiredMarks);
                foreach ($requiredMarks as $difficulty => $targetMarks) {
                    if ($targetMarks <= 0)
                        continue; // skip if no marks needed

                    // Get random questions for this CLO and difficulty
                    $questions = DB::table('qb_questions_fest')
                        ->select('id', 'difficulty_index', 'q_clo_column', 'program_id', 'course_id', 'faculty_id', 'q_marks')
                        ->when($clo !== null, function ($query) use ($clo) {
                            return $query->where('q_clo_column', $clo);
                        })
                        ->when($termType !== null, function ($query) use ($termType) {
                            return $query->where('q_type_term', $termType);
                        })
                        ->where('difficulty_index', $difficulty)
                        ->where('program_id', $paperGeneration->program_id)
                        ->where('course_id', $paperGeneration->course_id)
                        ->where('faculty_id', $paperGeneration->faculty_id)
                        ->whereIn('status', ['Approved', 'New'])
                        ->when($getqbFaculty->pluck('faculty_ids')->contains($paperGeneration->faculty_id), function ($query) use ($datajsn) {
                            $query->where('project_id', $datajsn[0]->project_id);
                        })

                        ->inRandomOrder()
                        ->get();
                    // dd( $questions );
                    $selected = collect();
                    $total = 0;

                    foreach ($questions as $question) {
                        if ($total + $question->q_marks <= $targetMarks) {
                            $selected->push($question);
                            $total += $question->q_marks;

                            if ($total == $targetMarks)
                                break;
                        }
                    }

                    $finalSelectedQuestions = $finalSelectedQuestions->merge($selected);
                }
            }

            // ✅ Output selected question IDs
            $questionIds = $finalSelectedQuestions->pluck('id');
            // dd($questionIds);
            TempSyncX14::create([
                'qids_json' => '{PID: ' . $paperGeneration->id . '} ' . json_encode($questionIds),
                'click_time' => Carbon::now(),
                'r_m_dindex_json' => json_encode($requiredMarks),
                'program_id' => $paperGeneration->program_id,
                'course_id' => $paperGeneration->course_id,
                'faculty_id' => $paperGeneration->faculty_id,
                'offer_no' => $paperGeneration->offer_no,
                'click_id' => Auth::user()->emp_id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),


            ]);

            // dd($paperGeneration,  $questionIds);
            $paper_questions = [];

            // foreach ($paper as $pap) {
            foreach ($questionIds as $pap) {
                $questions = DB::table('qb_questions_fest')
                    ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
                    ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
                    ->where('qb_questions_fest.id', '=', $pap)
                    ->select(
                        'qb_questions_fest.id as question_id',
                        'qb_questions_fest.question as question_text',
                        'qb_questions_fest.q_marks as question_marks',
                        'qb_questions_fest.q_clo_column as question_q_clo_column',
                        'qb_answers_fest.opt1',
                        'qb_answers_fest.opt1_status',
                        'qb_answers_fest.opt2',
                        'qb_answers_fest.opt2_status',
                        'qb_answers_fest.opt3',
                        'qb_answers_fest.opt3_status',
                        'qb_answers_fest.opt4',
                        'qb_answers_fest.opt4_status',
                        'qb_answers_fest.opt5',
                        'qb_answers_fest.opt5_status',
                        'qb_images_fest.id as image_id',
                        'qb_images_fest.question_image_upload as image_name'
                    )
                    ->first();

                if ($questions) {
                    // Clean options using the helper method for index 1 to 4
                    // $questions->question_text = str_replace("&", "and", $questions->question_text);
                    $decryptedQuestion = NotificationHelper::customEcrypto($questions->question_text, $facultySecret);
                    // dd( $decryptedQuestion);
                    // Clean options using the helper method for index 1 to 4
                    $questions->question_text = str_replace(["&", "\r", "\n"], ["and", "", ""], $decryptedQuestion);
                    $questions->opt1 = NotificationHelper::cleanOption($questions->opt1, 1);
                    $questions->opt2 = NotificationHelper::cleanOption($questions->opt2, 1);
                    $questions->opt3 = NotificationHelper::cleanOption($questions->opt3, 1);
                    $questions->opt4 = NotificationHelper::cleanOption($questions->opt4, 1);
                    $questions->opt5 = NotificationHelper::cleanOption($questions->opt5, 1); // Optional, index 5 won't trigger the replacement
                }

                array_push($paper_questions, $questions);
            }

            $txtFileName = 'paper_f' . $id . $getCombineName . '.txt';
            $xmlFileName = 'paper_f' . $id . $getCombineName . '.xml';

            // Clear the text file content before writing to prevent duplication
            Storage::put($txtFileName, '');

            // Append paper questions to text file
            foreach ($paper_questions as $index => $pap_ques) {
                if ($pap_ques !== null && is_object($pap_ques)) {
                    $questionString = $pap_ques->question_text . ': ' .
                        (isset($pap_ques->image_id) ? url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) : '') .
                        ' [' . $pap_ques->question_id . ']' . ' [Marks: ' . $pap_ques->question_marks . ' CLO: ' . $pap_ques->question_q_clo_column . ']';

                    if ($index === 0) {
                        Storage::put($txtFileName, $questionString);
                    } else {
                        Storage::append($txtFileName, "\n" . $questionString);
                    }

                    if (isset($pap_ques->image_id)) {
                        Storage::append($txtFileName, "\nFollow these steps:\n1. Copy the image link below and paste it in your browser:\n" .
                            url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) . "\n" .
                            "2. Then you will see an image of your question.\n");
                    }

                    // foreach (range(1, 5) as $optNum) {
                    //     $optKey = 'opt' . $optNum;
                    //     if (!empty($pap_ques->$optKey)) {
                    //         Storage::append($txtFileName, trim($pap_ques->$optKey));
                    //     }
                    // }

                    // foreach (range(1, 5) as $optNum) {
                    //     $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
                    //     if (isset($pap_ques->$optKey)) { // Check if the option is set
                    //         $prefix = chr(64 + $optNum) . ') '; // A), B), ..., E)
                    //         $value = trim($pap_ques->$optKey);

                    //         // Convert integer 0 to string "0"
                    //         if ($value === '0' || $value === 0) {
                    //             // Ensure the prefix is included
                    //             if (substr($value, 0, 3) !== $prefix) {
                    //                 $value = $prefix . '"0"';
                    //             } else {
                    //                 $value = $prefix . '"0"';
                    //             }
                    //         } else {
                    //             // Add prefix if not already present
                    //             if (substr($value, 0, 3) !== $prefix) {
                    //                 $value = $prefix . $value;
                    //             }
                    //         }

                    //         // Append the processed value to the file
                    //         Storage::append($txtFileName, $value);
                    //     }
                    // }


                    foreach (range(1, 5) as $optNum) {
                        $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
                        if (isset($pap_ques->$optKey)) {
                            $prefix = chr(64 + $optNum) . ') '; // A), B), ..., E)
                            $value = trim($pap_ques->$optKey);

                            // Skip if value is null or empty AFTER trimming
                            if ($value === '' || $value === null) {
                                continue;
                            }

                            // Convert integer 0 to string "0"
                            if ($value === '0' || $value === 0) {
                                $value = $prefix . '"0"';
                            } else {
                                // Add prefix if not already present
                                if (substr($value, 0, 3) !== $prefix) {
                                    $value = $prefix . $value;
                                }
                            }

                            // Save value
                            Storage::append($txtFileName, $value);
                        }
                    }


                    foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
                        if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
                            Storage::append('paper_f' . $id . $getCombineName . '.txt', 'ANSWER: ' . $answer);
                        }
                    }
                }
            }

            $xml = new SimpleXMLElement('<quiz></quiz>');

            foreach ($paper_questions as $pap_ques) {
                if ($pap_ques !== null && is_object($pap_ques)) {
                    // Add a new question element
                    $questionXML = $xml->addChild('question');
                    $questionXML->addAttribute('type', 'multichoice');

                    // Add question name and text
                    $nameXML = $questionXML->addChild('name');
                    $decryptedQuestion = NotificationHelper::customEcrypto($pap_ques->question_text, $facultySecret);
                    $nameXML->addChild('text', htmlspecialchars($decryptedQuestion));

                    // $nameXML->addChild('text', htmlspecialchars($pap_ques->question_text));

                    // Add question text
                    $questiontextXML = $questionXML->addChild('questiontext', '', 'html');
                    $markText = '';
                    $cloText = '';

                    if (!empty($pap_ques->question_marks)) {
                        $markText .= ' [Marks: ' . $pap_ques->question_marks . ']';
                    }

                    if (!empty($pap_ques->question_q_clo_column)) {
                        $cloText .= ' [CLO: ' . $pap_ques->question_q_clo_column . ']';
                    }

                    if (isset($pap_ques->image_id)) {

                        // ===================== old code=============
                        //                         $contextOptions = [
                        //                             "ssl" => [
                        //                                 "verify_peer" => false,
                        //                                 "verify_peer_name" => false,
                        //                             ]
                        //                         ];
                        //                         // $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
                        //                         $url = 'https://ums.hamdard.edu.pk/public/qbank/fest_image_upload/' . $pap_ques->image_name;
                        //                         $context = stream_context_create($contextOptions);
                        // $headers = get_headers($url, 1, $context);
                        //                         // if (isset($url)) {
                        //                         // if (File::exists($imagePath)) {
                        //                         $mimeType =  $headers['Content-Type'];

                        //                         $imageData = base64_encode(file_get_contents($url));
                        //                         $imageSrc = "data:$mimeType;base64,$imageData";
                        //                         $imgTag = '<img width="450" height="150px" src="' . $imageSrc . '" />';
                        //                         // $questionXML->addChild('image', $imgTag);
                        //                         // }

                        // ===================== old code=============

                        $url = 'https://ums.hamdard.edu.pk/public/qbank/fest_image_upload/' . $pap_ques->image_name;

                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_HEADER, true);
                        curl_setopt($ch, CURLOPT_NOBODY, false); // false because we want both headers and body
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // only for dev/test
                        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // only for dev/test

                        $response = curl_exec($ch);
                        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
                        $mimeType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
                        $body = substr($response, $headerSize);
                        curl_close($ch);

                        // Base64 encode the image
                        $imageData = base64_encode($body);
                        $imageSrc = "data:$mimeType;base64,$imageData";
                        $imgTag = '<img width="450" height="150px" src="' . $imageSrc . '" />';

                        // Add image inside CDATA
                        $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $imgTag . ']]>');

                        // $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $imgTag . ' ' . $markText . ' ' . $cloText . ']]>');
                    } else {
                        $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $markText . ' ' . $cloText . ']]>');
                    }

                    // Add other necessary elements
                    $questionXML->addChild('defaultgrade', '1.0000000');
                    $questionXML->addChild('penalty', '0.0000000');
                    $questionXML->addChild('hidden', '0');
                    $questionXML->addChild('single', 'true');
                    $questionXML->addChild('shuffleanswers', 'true');
                    $questionXML->addChild('answernumbering', 'abc');

                    // Image handling

                    // Options
                    foreach (range(1, 5) as $optNum) {
                        $optKey = 'opt' . $optNum;
                        if (!empty($pap_ques->$optKey)) {
                            $answerXML = $questionXML->addChild('answer');
                            $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
                            $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
                            $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
                        }
                    }

                    // foreach (range(1, 5) as $optNum) {
                    //     $optKey = 'opt' . $optNum;
                    //     if (!empty($pap_ques->$optKey)) {
                    //         $answerXML = $questionXML->addChild('answer');
                    //         $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
                    //         $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
                    //         $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
                    //     }
                    // }

                    // foreach (range(1, 5) as $optNum) {
                    //     $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
                    //     if (!empty($pap_ques->$optKey)) {
                    //         $answerXML = $questionXML->addChild('answer');

                    //         // Check and convert zero to string "0"
                    //         $value = $pap_ques->$optKey;
                    //         if ($value === '0' || $value === 0) {
                    //             $value = '"0"'; // Replace integer 0 with string "0"
                    //         }

                    //         // Add the answer attributes and child nodes
                    //         $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
                    //         $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $value . ']]>'));
                    //         $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
                    //     }
                    // }

                    // Correct answer handling
                    $correctAnswer = '';
                    foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
                        if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
                            $correctAnswer .= 'ANSWER: ' . $answer . ' ';
                        }
                    }
                    $questionXML->addChild('correct_answer', trim($correctAnswer));
                }
            }

            // Save XML to a file
            $xmlContent = $xml->asXML();
            $xmlContent = str_replace("&lt;", "<", $xmlContent);
            $xmlContent = str_replace("&gt;", ">", $xmlContent);
            // $xmlContent = str_replace("A) ", "", $xmlContent);
            // $xmlContent = str_replace("B) ", "", $xmlContent);
            // $xmlContent = str_replace("C) ", "", $xmlContent);
            // $xmlContent = str_replace("D) ", "", $xmlContent);
            // $xmlContent = str_replace("E) ", "", $xmlContent);
            $xmlContent = str_replace("Please See Your Question on this url", "Please See Your Question on this image", $xmlContent);

            // dd($xmlContent );
            $fileName = 'paper_f' . $id . $getCombineName . '.xml';
            Storage::disk('local')->put($fileName, $xmlContent);

            // return response()->download(storage_path("app/$fileName"));
            // Create XML file
            // $xml = new SimpleXMLElement('<quiz></quiz>');

            // foreach ($paper_questions as $pap_ques) {
            //     if ($pap_ques !== null && is_object($pap_ques)) {
            //         $questionXML = $xml->addChild('<question type="multichoice">');
            //         $questionXML->addChild('name');

            //         $questionXML->addChild('text', htmlspecialchars($pap_ques->question_text));
            //         $questionXML->addChild('marks', $pap_ques->question_marks);

            //         if (isset($pap_ques->image_id)) {
            //             $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
            //             $mimeType = File::mimeType($imagePath);
            //             $imageData = base64_encode(File::get($imagePath));
            //             $imageSrc = "data:$mimeType;base64," . $imageData;
            //             $imgTag = '<img src="' . $imageSrc . '" />';
            //             $questionXML->addChild('image')->addCData($imgTag);
            //         }

            //         $optionsXML = $questionXML->addChild('options');
            //         foreach (range(1, 5) as $optNum) {
            //             $optKey = 'opt' . $optNum;
            //             if (!empty($pap_ques->$optKey)) {
            //                 $optionsXML->addChild('option', htmlspecialchars($pap_ques->$optKey));
            //             }
            //         }

            //         $correctAnswer = '';
            //         foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
            //             if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
            //                 $correctAnswer .= 'ANSWER: ' . $answer . ' ';
            //             }
            //         }
            //         $questionXML->addChild('correct_answer', trim($correctAnswer));

            //     }
            // }

            // Storage::put($xmlFileName, $xml->asXML());

            // // Return download links for both files
            $txtFilePath = storage_path('app/' . $txtFileName);
            $xmlFilePath = storage_path('app/' . $xmlFileName);

            // // Use a zip file to provide both files in a single download
            $zipFileName = 'paper_' . $id . $getCombineName . '_downloads.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            // // Create a zip file with both the TXT and XML
            $zip = new \ZipArchive;
            if ($zip->open($zipFilePath, \ZipArchive::CREATE) === TRUE) {
                $zip->addFile($txtFilePath, $txtFileName);
                $zip->addFile($xmlFilePath, $xmlFileName);
                $zip->close();
            }

            // Initiate download of the zip file
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    // ====================  fest paper chairman screen start

    function festChairmanScreenPaperList()
    {
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
        $faculty_id = Auth::user()->faculty_id;
        $user_id = Auth::user()->emp_id;

        if ($switch_On_Or_Off) {
            $getOffer_no_with_info = DB::table('qb_fest_paper')
                ->select(
                    'qb_fest_paper.*',
                    'programs.program_short_name as programs_program_short_name',
                    'courses.course_id as courses_course_id',
                    'courses.course_code as courses_course_code',
                    'courses.course_title as courses_course_title',
                    'faculties.faculty_short_name as faculties_faculty_short_name',
                    'active_offerings.offer_type as active_offerings_offer_type',
                    'employees.emp_name as teacher_name'
                )
                ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fest_paper.user_id')
                ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
                ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
                ->where('qb_fest_paper.faculty_id', $faculty_id)
                // ->whereIn('qb_fest_paper.faculty_id', [1, 6])
                // ->where('qb_fest_paper.faculty_id', '<>', '5')
                ->when($user_id == 10779, function ($query) {
                    return $query->where('qb_fest_paper.program_id', '15'); // Apply filter only if user_id is 10779
                })
                ->orderBy('created_at', 'desc')
                ->distinct()
                ->get();

            return view('qbank.papers.paper-fest.papers_chairman_screen_list_fest', ['getOffer_no_with_info' => $getOffer_no_with_info]);
        } else {
            return redirect()->back()->withErrors(['error' => 'No data found!']);
        }
    }

    // ====================  fest paper chairman screen end

    // ====================  fest paper Examination screen start

    function festExaminationPaperList(Request $request)
    {
        // dd($request->input('facultyId'));
        // dd( $getCampus);
        $switch_On_Or_Off = DB::table('table_qb_on_off')->first()->status;
        if ($switch_On_Or_Off) {
            $getCampus = SacampusempWise::where('emp_id', auth()->user()->emp_id)->where('status', '1')->first()->project_ids;

            $facultyId = $request->input('faculty_id');
            // dd( $facultyId );
            $offer_no = trim($request->input('offer_no'));
            $fromDateInput = $request->input('end_date');
            $toDateInput = $request->input('start_date');     // e.g. 09-APR-25

            // dd($fromDateInput, $toDateInput,  $facultyId);




            // dd($fromDate, $toDate,  $facultyId);
            if (!empty($facultyId) || !empty($offer_no)) {
                $getOffer_no_with_info = DB::table('qb_fest_paper')
                    ->select(
                        'qb_fest_paper.*',
                        'programs.program_short_name as programs_program_short_name',
                        'courses.course_id as courses_course_id',
                        'courses.course_code as courses_course_code',
                        'courses.course_title as courses_course_title',
                        'faculties.faculty_short_name as faculties_faculty_short_name',
                        'active_offerings.offer_type as active_offerings_offer_type',
                        'employees.emp_name as teacher_name',
                        'all_offerings.offer_no as all_offer_no',
                        'all_offerings.project_id as all_offering_project_id',
                    )
                    ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fest_paper.user_id')
                    ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
                    ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
                    ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
                    ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
                    ->leftJoin(DB::raw("all_offerings"), function ($join) {
                        $join->on(DB::raw("TO_CHAR(all_offerings.offer_no)"), '=', 'qb_fest_paper.offer_no');
                    })

                    ->when($offer_no, function ($query, $offer_no) {
                        $query->where('qb_fest_paper.offer_no', $offer_no);
                    })
                    ->when($facultyId, function ($query, $facultyId) {
                        $query->where('qb_fest_paper.faculty_id', $facultyId);
                    })
                    ->when($fromDateInput, function ($query, $fromDateInput) {
                        $query->whereRaw("TRUNC(qb_fest_paper.created_at) >= DATE '$fromDateInput'");
                    })
                    ->when($toDateInput, function ($query, $toDateInput) {
                        $query->whereRaw("TRUNC(qb_fest_paper.created_at) <= DATE '$toDateInput'");
                    })
                    ->when($getCampus, function ($query) use ($getCampus) {
                        $query->whereIn('all_offerings.project_id', $getCampus);
                    })
                    ->where('qb_fest_paper.faculty_id', '<>', '4') // tahir baig s issue resolved
                    ->orderBy('created_at', 'desc')
                    ->distinct()
                    ->get();
                // dd($getOffer_no_with_info);
                return view('qbank.papers.paper-fest.papers_examination_list_fest', ['getOffer_no_with_info' => $getOffer_no_with_info]);
            } else {
                return view('qbank.papers.paper-fest.papers_examination_list_fest', ['getOffer_no_with_info' => []]);
            }
        } else {
            return view('qbank.papers.paper-fest.papers_examination_list_fest', ['getOffer_no_with_info' => []]);

            // return redirect()->back()->withErrors(['error' => 'Already Paper has been created!']);
        }
    }
    // ====================  fest paper Examination screen end


    // ====================  fest paper create end

    // ====================  FHMS paper create start


    function creatFHMS()
    {
        $activePorgram = DB::table('active_offerings')->whereIn('faculty_id', [3, 5])->get();

        return view('qbank.papers.paper-fest.create_paper_fhms', ['activePorgram' => $activePorgram]);
    }

    public function creatFHMS_post(Request $request)
    {
        // Validate the number of questions
        $selectedTerm = $request->term_type == 'mid_Term' ? 'MID TERM' : ($request->term_type == 'final_term' ? 'FINAL TERM' : null);
        $request->validate([
            'number_of_question' => 'required|integer|min:1',
            'offer_no' => 'required', // Add any other necessary validations
        ]);

        // Get offering information
        $offer_no_info = DB::table('active_offerings')->where('offer_no', $request->offer_no)->first();

        if (!$offer_no_info) {
            return back()->withErrors(['message' => 'Offering not found.']);
        }

        // Prepare paper data
        $paperArray = [
            'user_id' => Auth::user()->emp_id,
            'program_id' => $offer_no_info->program_id,
            'faculty_id' => $offer_no_info->faculty_id,
            'course_id' => $offer_no_info->course_id,
            'offer_no' => $offer_no_info->offer_no,
            'offer_type' => $offer_no_info->offer_type,
            'number_of_questions' => $request->number_of_question,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        // Insert paper and get its ID
        $qb_fest_paper_id = DB::table('qb_fest_paper')->insertGetId($paperArray);

        // Get all questions based on the offer number
        $qb_questions_fest = DB::table('qb_questions_fest')
            ->where('offer_no', $request->offer_no)
            ->where('q_type_term', $selectedTerm)
            ->whereNotIn('status', ['Archived', 'Reverted'])
            ->get();

        // Check if there are enough questions
        if ($qb_questions_fest->count() < $request->number_of_question) {
            return back()->withErrors(['message' => 'Not enough questions available.']);
        }

        // Randomly select question IDs
        $randomQuestions = $qb_questions_fest->random($request->number_of_question);

        // Insert selected questions into qb_paper_fhms_paper_detail
        foreach ($randomQuestions as $question) {
            DB::table('qb_paper_fhms_paper_detail')->insert([
                'qb_fest_paper_id' => $qb_fest_paper_id,
                'qb_questions_fhms_id' => $question->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        return redirect()->route('f-questions-delete-paper_List_FHMS');
    }

    function creat_List_FHMS()
    {
        // Retrieve data from the qb_fest_paper table
        $getpaper_fhms = DB::table('qb_fest_paper')->whereIn('faculty_id', [3, 5])->get();

        // Return the view with the data
        return view('qbank.papers.paper-fest.list_paper_fhms', ['getpaper_fhms' => $getpaper_fhms]);
    }

    public function paperDownload_FHMS(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;

        $localIP = $_SERVER["REMOTE_ADDR"];
        $clientIP = $request->ip();
        $clientIP = gethostbyaddr($clientIP);

        $download_date = date('y-M-d H:i:s');
        $faculty = DB::table('qb_fest_paper')
            ->leftJoin('faculties', 'qb_fest_paper.faculty_id', '=', 'faculties.faculty_id')
            ->where('qb_fest_paper.id', $id)
            ->select(
                'qb_fest_paper.id as paperid',
                'faculties.faculty_id as faculty_id_main',
                'faculties.faculty_short_name as faculty_short_name_main'
            )
            ->first();

        $getCombineName = $faculty->faculty_short_name_main ?? 'Nop';

        $paper_detail = [
            'emp_id' => $emp_code,
            'course_title' => $id,
            'uploaded_date' => $download_date,
            'page_name' => 'Qbank FHMS Download Paper',
            'paper_type' => 'objective',
            'ip' => $localIP,
            'sys_name' => $clientIP,
            'action' => 'Download',
            'created_at' => Carbon::now()
        ];

        DB::table('online_paper_sub_log')->insert($paper_detail);

        $paper = DB::table('qb_paper_fhms_paper_detail')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fhms_id');

        $paper_questions = [];

        foreach ($paper as $pap) {
            $questions = DB::table('qb_questions_fest')
                ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
                ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
                ->where('qb_questions_fest.id', '=', $pap)
                ->select(
                    'qb_questions_fest.id as question_id',
                    'qb_questions_fest.question as question_text',
                    'qb_answers_fest.id as ans_id',
                    'qb_answers_fest.q_id as ans_q_id',
                    'qb_answers_fest.opt1',
                    'qb_answers_fest.opt1_status',
                    'qb_answers_fest.opt2',
                    'qb_answers_fest.opt2_status',
                    'qb_answers_fest.opt3',
                    'qb_answers_fest.opt3_status',
                    'qb_answers_fest.opt4',
                    'qb_answers_fest.opt4_status',
                    'qb_answers_fest.opt5',
                    'qb_answers_fest.opt5_status',
                    'qb_images_fest.id as image_id',
                    'qb_images_fest.question_image_upload as image_name'
                )
                ->first();

            array_push($paper_questions, $questions);
        }

        // Clear the file content before writing to prevent duplication
        Storage::put('paper_FHMS' . $id . '.txt', '');

        // Append paper questions
        foreach ($paper_questions as $index => $pap_ques) {
            if ($pap_ques !== null && is_object($pap_ques)) {
                // Construct the string with question text and image URL if available
                $questionString = $pap_ques->question_text . ': ' .
                    (isset($pap_ques->image_id) ? url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) : '') .
                    ' [' . $pap_ques->question_id . ']';

                // Write question with ID
                if ($index === 0) {
                    Storage::put('paper_FHMS' . $id . '.txt', $questionString);
                } else {
                    Storage::append('paper_FHMS' . $id . '.txt', "\n" . $questionString);
                }

                // Append hard-coded instructions if image_id exists
                if (isset($pap_ques->image_id)) {
                    Storage::append('paper_FHMS' . $id . '.txt', "\nFollow these steps:\n1. Copy the image link below and paste it in your browser:\n" .
                        url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) . "\n" .
                        "2. Then you will see an image of your question.\n");
                }

                // Append options if they are not empty
                // foreach (range(1, 5) as $optNum) {
                //     $optKey = 'opt' . $optNum;
                //     if (!empty($pap_ques->$optKey)) {
                //         Storage::append('paper_FHMS' . $id . '.txt', trim($pap_ques->$optKey));
                //     }
                // }

                foreach (range(1, 5) as $optNum) {
                    $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
                    if (!empty($pap_ques->$optKey)) {
                        $prefix = chr(64 + $optNum) . ') '; // A), B), ..., E)
                        $value = trim($pap_ques->$optKey);

                        // Check if the option starts with the required prefix
                        if (substr($value, 0, 3) !== $prefix) {
                            $value = $prefix . $value; // Concatenate the prefix if not present
                        }

                        Storage::append('paper_FHMS' . $id . '.txt', $value);
                    }
                }

                // Append correct answer based on opt statuses
                foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
                    if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
                        Storage::append('paper_FHMS' . $id . '.txt', 'ANSWER: ' . $answer);
                    }
                }
            } else {
                // Redirect if no questions are found
                return redirect()->route('paper-paperDownload_FHMS')->with('success', 'Paper Created Successfully');
            }
        }

        return response()->download(storage_path('app/paper_FHMS' . $id . '.txt'));
    }

    //     function paperDownload_FHMS(Request $request, $id){

    //         $emp_code = auth()->user()->emp_id;

    //         $localIP = $_SERVER["REMOTE_ADDR"];
    //         $clientIP = $request->ip();
    //         $clientIP = gethostbyaddr($clientIP);

    //         $download_date = date('y-M-d H:i:s');
    //         $faculty = DB::table('qb_fest_paper')
    //         ->leftJoin('faculties', 'qb_fest_paper.faculty_id', '=', 'faculties.faculty_id')
    //         ->where('qb_fest_paper.id', $id)
    //         ->select(
    //             'qb_fest_paper.id as paperid',
    //             'faculties.faculty_id as faculty_id_main',
    //             'faculties.faculty_short_name as faculty_short_name_main'
    //         )
    //         ->first();

    //         $getCombineName = $faculty->faculty_short_name_main ?? 'Nop';

    //         $paper_detail = [
    //             'emp_id' => $emp_code,
    //             'course_title' => $id,
    //             'uploaded_date' => $download_date,
    //             'page_name' => 'Qbank FHMS Download Paper',
    //             'paper_type' => 'objective',
    //             'ip' => $localIP,
    //             'sys_name' => $clientIP,
    //             'action' => 'Download'
    //         ];

    //         DB::table('online_paper_sub_log')->insert($paper_detail);

    //         DB::table('online_paper_sub_log')->insert($paper_detail);

    //         // Get paper questions
    //         $paper = DB::table('qb_paper_questions_fest')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
    //         $paper_questions = [];

    //         foreach ($paper as $pap) {
    //             $questions = DB::table('qb_questions_fest')
    //                 ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
    //                 ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
    //                 ->where('qb_questions_fest.id', '=', $pap)
    //                 ->select(
    //                     'qb_questions_fest.id as question_id',
    //                     'qb_questions_fest.question as question_text',
    //                     'qb_questions_fest.q_marks as question_marks',
    //                     'qb_answers_fest.opt1',
    //                     'qb_answers_fest.opt1_status',
    //                     'qb_answers_fest.opt2',
    //                     'qb_answers_fest.opt2_status',
    //                     'qb_answers_fest.opt3',
    //                     'qb_answers_fest.opt3_status',
    //                     'qb_answers_fest.opt4',
    //                     'qb_answers_fest.opt4_status',
    //                     'qb_answers_fest.opt5',
    //                     'qb_answers_fest.opt5_status',
    //                     'qb_images_fest.id as image_id',
    //                     'qb_images_fest.question_image_upload as image_name'
    //                 )
    //                 ->first();

    //             array_push($paper_questions, $questions);
    //         }

    //         $txtFileName = 'paper_FHMS' . $id . $getCombineName . '.txt';
    //         $xmlFileName = 'paper_FHMS' . $id . $getCombineName . '.xml';

    //         // Clear the text file content before writing to prevent duplication
    //         Storage::put($txtFileName, '');

    //         // Append paper questions to text file
    //         foreach ($paper_questions as $index => $pap_ques) {
    //             if ($pap_ques !== null && is_object($pap_ques)) {
    //                 $questionString = $pap_ques->question_text . ': ' .
    //                     (isset($pap_ques->image_id) ? url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) : '') .
    //                     ' [' . $pap_ques->question_id . ']' .  ' [Marks: ' . $pap_ques->question_marks . ']';

    //                 if ($index === 0) {
    //                     Storage::put($txtFileName, $questionString);
    //                 } else {
    //                     Storage::append($txtFileName, "\n" . $questionString);
    //                 }

    //                 if (isset($pap_ques->image_id)) {
    //                     Storage::append($txtFileName, "\nFollow these steps:\n1. Copy the image link below and paste it in your browser:\n" .
    //                         url('image/f-questions/' . bin2hex(base64_encode($pap_ques->image_id))) . "\n" .
    //                         "2. Then you will see an image of your question.\n");
    //                 }

    //                 foreach (range(1, 5) as $optNum) {
    //                     $optKey = 'opt' . $optNum;
    //                     if (!empty($pap_ques->$optKey)) {
    //                         Storage::append($txtFileName, trim($pap_ques->$optKey));
    //                     }
    //                 }

    //                 foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
    //                     if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
    //                         Storage::append('paper_FHMS' . $id . $getCombineName . '.txt', 'ANSWER: ' . $answer);
    //                     }
    //                 }

    //             }
    //         }
    //   $xml = new SimpleXMLElement('<quiz></quiz>');

    //     foreach ($paper_questions as $pap_ques) {
    //         if ($pap_ques !== null && is_object($pap_ques)) {
    //             // Add a new question element
    //             $questionXML = $xml->addChild('question');
    //             $questionXML->addAttribute('type', 'multichoice');

    //             // Add question name and text
    //             $nameXML = $questionXML->addChild('name');
    //             $nameXML->addChild('text', htmlspecialchars($pap_ques->question_text));

    //             // Add question text
    //             $questiontextXML = $questionXML->addChild('questiontext', '', 'html');
    //             if (isset($pap_ques->image_id)) {
    //                 // $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
    //                 $url = 'https://ums.hamdard.edu.pk/public/qbank/fest_image_upload/'. $pap_ques->image_name;
    //                 $headers = get_headers($url, 1);
    //                 // if (isset($url)) {
    //                     // if (File::exists($imagePath)) {
    //                     $mimeType =  $headers['Content-Type'];

    //                     $imageData = base64_encode(file_get_contents($url));
    //                     $imageSrc = "data:$mimeType;base64,$imageData";
    //                     $imgTag = '<img width="450" height="150px" src="' . $imageSrc . '" />';
    //                     // $questionXML->addChild('image', $imgTag);
    //                 // }
    //             $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' '. $imgTag.']]>');

    //             }else{
    //                 $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ']]>');

    //             }

    //             // Add other necessary elements
    //             $questionXML->addChild('defaultgrade', '1.0000000');
    //             $questionXML->addChild('penalty', '0.0000000');
    //             $questionXML->addChild('hidden', '0');
    //             $questionXML->addChild('single', 'true');
    //             $questionXML->addChild('shuffleanswers', 'true');
    //             $questionXML->addChild('answernumbering', 'abc');

    //             // Image handling

    //             // Options
    //             foreach (range(1, 5) as $optNum) {
    //                 $optKey = 'opt' . $optNum;
    //                 if (!empty($pap_ques->$optKey)) {
    //                     $answerXML = $questionXML->addChild('answer');
    //                     $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
    //                     $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
    //                     $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
    //                 }
    //             }

    //             // Correct answer handling
    //             $correctAnswer = '';
    //             foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
    //                 if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
    //                     $correctAnswer .= 'ANSWER: ' . $answer . ' ';
    //                 }
    //             }
    //             $questionXML->addChild('correct_answer', trim($correctAnswer));
    //         }
    //     }

    //     // Save XML to a file
    //     $xmlContent = $xml->asXML();
    //     $xmlContent = str_replace("&lt;", "<", $xmlContent);
    //     $xmlContent = str_replace("&gt;", ">", $xmlContent);
    //     $xmlContent = str_replace("Please See Your Question on this url", "Please See Your Question on this image", $xmlContent);

    //     // dd($xmlContent );
    //     $fileName = 'paper_FHMS' . $id . $getCombineName . '.xml';
    //     Storage::disk('local')->put($fileName, $xmlContent);


    //     return response()->download(storage_path("app/$fileName"));

    //         // Create XML file
    //         // $xml = new SimpleXMLElement('<quiz></quiz>');

    //         // foreach ($paper_questions as $pap_ques) {
    //         //     if ($pap_ques !== null && is_object($pap_ques)) {
    //         //         $questionXML = $xml->addChild('<question type="multichoice">');
    //         //         $questionXML->addChild('name');

    //         //         $questionXML->addChild('text', htmlspecialchars($pap_ques->question_text));
    //         //         $questionXML->addChild('marks', $pap_ques->question_marks);

    //         //         if (isset($pap_ques->image_id)) {
    //         //             $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
    //         //             $mimeType = File::mimeType($imagePath);
    //         //             $imageData = base64_encode(File::get($imagePath));
    //         //             $imageSrc = "data:$mimeType;base64," . $imageData;
    //         //             $imgTag = '<img src="' . $imageSrc . '" />';
    //         //             $questionXML->addChild('image')->addCData($imgTag);
    //         //         }

    //         //         $optionsXML = $questionXML->addChild('options');
    //         //         foreach (range(1, 5) as $optNum) {
    //         //             $optKey = 'opt' . $optNum;
    //         //             if (!empty($pap_ques->$optKey)) {
    //         //                 $optionsXML->addChild('option', htmlspecialchars($pap_ques->$optKey));
    //         //             }
    //         //         }

    //         //         $correctAnswer = '';
    //         //         foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
    //         //             if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
    //         //                 $correctAnswer .= 'ANSWER: ' . $answer . ' ';
    //         //             }
    //         //         }
    //         //         $questionXML->addChild('correct_answer', trim($correctAnswer));

    //         //     }
    //         // }

    //         // Storage::put($xmlFileName, $xml->asXML());

    //         // // Return download links for both files
    //         // $txtFilePath = storage_path('app/' . $txtFileName);
    //         // $xmlFilePath = storage_path('app/' . $xmlFileName);

    //         // // Use a zip file to provide both files in a single download
    //         // $zipFileName = 'paper_' . $id . '_downloads.zip';
    //         // $zipFilePath = storage_path('app/' . $zipFileName);

    //         // // Create a zip file with both the TXT and XML
    //         // $zip = new \ZipArchive;
    //         // if ($zip->open($zipFilePath, \ZipArchive::CREATE) === TRUE) {
    //         //     $zip->addFile($txtFilePath, $txtFileName);
    //         //     $zip->addFile($xmlFilePath, $xmlFileName);
    //         //     $zip->close();
    //         // }

    //         // // Initiate download of the zip file
    //         // return response()->download($zipFilePath)->deleteFileAfterSend(true);
    //     }

    // ====================  FHMS paper create end

    function error_access_denied()
    {
        return view('acl_old_new.access_denied');
    }

    public function generate_pdf_image_card()
    {
        $imagePath = public_path('assets/card/1.png'); // Is path par image upload karein

        // Image ko base64 encode karein
        $imageData = base64_encode(file_get_contents($imagePath));
        $base64Image = 'data:image/png;base64,' . $imageData;

        // HTML content for ID card with custom size
        $html = '
            <html>
            <body style="margin: 0; padding: 0; width: 100%; height: 100%;">
                <div style="
                    width: 158%;
                    height: 120%;
                    position: absolute;
                    top: -2;
                    left: -4;
                    background-image: url(' . $base64Image . ');
                    background-size: 100% 100%;
                    background-repeat: no-repeat;
                    background-position: center;
                    object-fit: cover;
                ">
                </div>
            </body>
            </html>
        ';

        // PDF generate karein
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

        // Custom paper size set karein
        $pdf->setPaper([30, -30, 220, 301], 'portrait'); // Aapke custom size ke hisaab se

        // PDF stream karein
        return $pdf->stream('school-id-card.pdf');
    }

    // ============================ get dental  topic with pdf =====================
    public function dental_topic_code_with_offer_no($offer_no)
    {
        $offer_no = isset($offer_no) ? base64_decode($offer_no) : null;
        $offer_no_by_info = DB::table('active_offerings')->where('offer_no', $offer_no)->first();
        $get_dental_topic_with_offer_no = DB::table('qb_dental_course_with_topics')
            ->leftjoin('courses', 'courses.course_id', '=', 'qb_dental_course_with_topics.course_id')
            ->select(
                'qb_dental_course_with_topics.course_code as topic_course_code',
                'qb_dental_course_with_topics.topic_name',
                'qb_dental_course_with_topics.id as topic_id',
                'qb_dental_course_with_topics.course_id as topic_course_id',
                'courses.course_title'
            )
            ->where('qb_dental_course_with_topics.course_id', $offer_no_by_info->course_id)
            ->where('qb_dental_course_with_topics.offer_type', $offer_no_by_info->offer_type)
            ->where('qb_dental_course_with_topics.program_id', $offer_no_by_info->program_id)
            ->where('qb_dental_course_with_topics.project_id', $offer_no_by_info->project_id)->get();
        // HTML content for the PDF

        //############ Permitir ver imagenes si falla ################################
        $contxt = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed' => TRUE,
            ]
        ]);

        $user = Auth::user();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::setOptions([
            'isHTML5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            "isPhpEnabled" => true,
            'defaultFont' => 'JameelNooriNastaleeq'

        ]);
        $pdf->getDomPDF()->setHttpContext($contxt);
        //#################################################################################

        $pdf->setPaper('A4', 'Portraits')->loadView('qbank.questions/pdf/dental-topic', ['offer_no_info' => $offer_no_by_info, 'get_dental_topic_with_offer_no' => $get_dental_topic_with_offer_no]);
        $fecha = date('d/m/Y');

        return $pdf->stream("dental_topics" . $fecha . ".pdf");
    }
    // ============================ get dental  topic with pdf =====================

    // ============================ fest paper questio watch ============

    public function questions_qBank_fest_paper_see(Request $request)
    {

        $id = isset($request->paramerer_1) ? base64_decode($request->paramerer_1) : null;
        $offer_type = isset($request->paramerer_2) ? base64_decode($request->paramerer_2) : null;
        $QB_FEST_PAPER = DB::table('qb_fest_paper')
            ->where('offer_type', $offer_type)
            ->where('faculty_id', '1')
            ->where('id', $id)
            ->where('q_view_status', '1')
            ->first();
        if (isset($QB_FEST_PAPER)) {
            $pluck_question_ids = DB::table('QB_PAPER_QUESTIONS_FEST')
                ->where('QB_FEST_PAPER_ID', $id)
                ->pluck('qb_questions_fest_id');

            // Initialize an empty array to hold the questions data
            $questionsData = [];

            foreach ($pluck_question_ids as $val) {
                // dd( $val);
                $getQuestionByofferNo = DB::table('qb_questions_fest')
                    ->select(
                        'qb_questions_fest.*',
                        'programs.program_id as programid',
                        'programs.program_short_name as program_short_name',
                        'faculties.faculty_short_name as faculty_short_name',
                        'qb_answers_fest.id as answerid',
                        'qb_answers_fest.q_id as questionid',
                        'qb_answers_fest.opt1 as answeroption1',
                        'qb_answers_fest.opt2 as answeroption2',
                        'qb_answers_fest.opt3 as answeroption3',
                        'qb_answers_fest.opt4 as answeroption4',
                        'qb_answers_fest.opt5 as answeroption5',
                        'qb_answers_fest.opt1_status as optionstatus1',
                        'qb_answers_fest.opt2_status as optionstatus2',
                        'qb_answers_fest.opt3_status as optionstatus3',
                        'qb_answers_fest.opt4_status as optionstatus4',
                        'qb_answers_fest.opt5_status as optionstatus5',
                        'qb_images_fest.id as imageId',
                        'qb_images_fest.question_image_upload as imageName'
                    )
                    ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
                    ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
                    ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
                    ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
                    ->leftJoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
                    // ->where('qb_questions_fest.status', '<>', 'Archived')
                    ->where('qb_questions_fest.id', $val)
                    ->orderBy('qb_questions_fest.q_clo_column', 'asc')
                    ->first();

                // Add the result to questionsData array
                // dd($getQuestionByofferNo);
                if ($getQuestionByofferNo) {
                    $questionsData[] = $getQuestionByofferNo;
                }
            }

            if (isset($questionsData) && count($questionsData) > 0) {
                return view('qbank.papers.paper-fest.fest-paper-question-view', ['data' => $questionsData]);
            } else {
                return redirect()->back()->withErrors('Records Not Found.');
            }
            // dd($questionsData);

            // Pass the collected data to the view
        } else {
            return redirect()->back()->withErrors('Records Not Found.');
        }
    }
    // ============================ fest paper questio watch============

    // duplication question check by course_id using offer_no
    // public function groupDuplicateQuestionsFacultyOfPharmacyAndAll($course_id)
    public function groupDuplicateQuestionsFacultyOfPharmacyAndAll(Request $req)
    {
        // dd($req->all());

        // Decode course ID
        $courseId = isset($req->c) && !empty($req->c) ? base64_decode($req->c) : null;
        $projectId = isset($req->p) && !empty($req->p) ? base64_decode($req->p) : null;
        $qterm = isset($req->q_type) && !empty($req->q_type) ? $req->q_type : null;
        // dd($courseId);
        $faculty_id = DB::table('all_offerings')->where('course_id', $courseId)->first()->faculty_id;


        // Fetch all questions for the given course
        // $questions = DB::table('qb_questions_fest')
        //     ->where('course_id', $courseId)
        //     ->where('qb_questions_fest.status', '<>', 'Archived')
        //     // ->where('qb_questions_fest.status', '<>', 'Approved')
        //     ->get(); // Fetch required columns

        $questions = [];

        if ($courseId || $projectId) {
            $questions = DB::table('qb_questions_fest')
                ->when($courseId, function ($query, $courseId) {
                    return $query->where('course_id', $courseId);
                })
                ->when($projectId, function ($query, $projectId) {
                    return $query->where('project_id', $projectId);
                })
                ->when($qterm, function ($query, $qterm) {
                    $map = [
                        'fin_mid_term' => ['FINAL TERM', 'MID TERM'],
                        'final'        => ['FINAL TERM'],
                        'mid'          => ['MID TERM'],
                        'annual'       => ['ANNUAL'],
                    ];

                    if (array_key_exists($qterm, $map)) {
                        $query->whereIn('qb_questions_fest.q_type_term', $map[$qterm]);
                    }
                })
                ->where('qb_questions_fest.status', '<>', 'Duplicated')
                ->where('qb_questions_fest.status', '<>', 'Archived')
                ->whereIn('status', ['Approved', 'New'])
                ->get();
        }

        // dd( $questions);





        $groupedQuestions = [];
        $usedIds = []; // To track already grouped IDs
        $ungroupedQuestions = [];
        if (isset($questions) && !empty($questions)) {


            foreach ($questions as $q1) {
                // Skip if the question is already grouped
                if (in_array($q1->id, $usedIds)) {
                    continue;
                }

                $currentGroup = [];
                foreach ($questions as $q2) {
                    if (
                        $q1->id != $q2->id &&
                        !in_array($q2->id, $usedIds) &&
                        $q1->q_type_term === $q2->q_type_term // Ensure both questions are from the same term
                    ) {
                        similar_text($q1->question, $q2->question, $percentage);

                        // Add to the group if the similarity percentage is >= 90
                        if ($percentage >= 90) {
                            $currentGroup[] = $q2;
                            $usedIds[] = $q2->id; // Track grouped IDs
                        }
                    }
                }

                // Add the base question to the group if there are matches
                if (!empty($currentGroup)) {
                    $currentGroup[] = $q1;
                    $usedIds[] = $q1->id;
                    $groupedQuestions[] = $currentGroup;
                }
            }

            // Include questions that are not part of any group
            $ungroupedQuestions = $questions->filter(fn($q) => !in_array($q->id, $usedIds));
        }

        // Debugging grouped and ungrouped questions
        // dd($ungroupedQuestions, $groupedQuestions);

        // Return the view with grouped and ungrouped questions
        return view('qbank.questions.fest.duplication-review.question-grouped-review', compact('groupedQuestions', 'ungroupedQuestions', 'faculty_id'));
    }

    public function qbank_deleted_action_list()
    {
        return view('qbank.q-bank-delete-action.delete-action-list');
    }

    public function q_bank_data_fetcht_list_for_delete(Request $request)
    {
        $offerNo = $request->offer_number_paper;
        $midFinalTerm = $request->paper_final_or_mid_term;

        // Fetch questions and answers based on the offer number
        $QB_FEST_PAPER = DB::table('qb_fest_paper')
            ->leftjoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
            ->leftJoin('employees', 'employees.emp_id', '=', 'qb_fest_paper.user_id')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
            ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
            ->where('offer_no', $offerNo)
            ->where('PAPER_TERM', $midFinalTerm)
            ->first();

        $QB_PAPER_QUESTIONS_FEST_COUNT = 0;
        if (isset($QB_FEST_PAPER)) {
            $QB_PAPER_QUESTIONS_FEST_COUNT = DB::table('QB_PAPER_QUESTIONS_FEST')
                ->where('QB_FEST_PAPER_ID', $QB_FEST_PAPER->id)
                ->count();
        }

        return response()->json([
            'QB_FEST_PAPER' => $QB_FEST_PAPER != null ? $QB_FEST_PAPER : 0,
            'QB_PAPER_QUESTIONS_FEST_COUNT' => $QB_PAPER_QUESTIONS_FEST_COUNT,
        ]);
    }

    public function q_bank_data_fetcht_list_for_deletion(Request $request)
    {
        $paperId = $request->id ? base64_decode($request->id) : 0;

        $QB_FEST_PAPER = DB::table('qb_fest_paper')->where('id', $paperId)->where('PAPER_TERM', $request->term)->first();

        if (count($QB_FEST_PAPER) > 0) {
            DB::tabletable('FESTPAPERQBPAPERBKHISTORY')->insert([
                'id' => $QB_FEST_PAPER->id ?? '',
                'user_id' => $QB_FEST_PAPER->user_id ?? '',  // Default to empty string if null
                'program_id' => $QB_FEST_PAPER->program_id ?? '',
                'faculty_id' => $QB_FEST_PAPER->faculty_id ?? '',
                'course_id' => $QB_FEST_PAPER->course_id ?? '',
                'clo' => $QB_FEST_PAPER->clo ?? '',
                'offer_no' => $QB_FEST_PAPER->offer_no ?? '',
                'offer_type' => $QB_FEST_PAPER->offer_type ?? '',
                'status' => $QB_FEST_PAPER->status ?? '',
                'updated_by' => $QB_FEST_PAPER->updated_by ?? '',
                'topic_name' => $QB_FEST_PAPER->topic_name ?? '',
                'book_reference' => $QB_FEST_PAPER->book_reference ?? '',
                'total_question' => $QB_FEST_PAPER->total_question ?? 0,  // Default to 0 if null
                'clo_per_question_count' => $QB_FEST_PAPER->clo_per_question_count ?? 0,
                'clo_per_question_marks' => $QB_FEST_PAPER->clo_per_question_marks ?? 0,
                'total_marks' => $QB_FEST_PAPER->total_marks ?? 0,
                'created_at' => $QB_FEST_PAPER->created_at ?? '',
                'updated_at' => $QB_FEST_PAPER->updated_at ?? '',
                'number_of_questions' => $QB_FEST_PAPER->number_of_questions ?? 0,
                'paper_time' => $QB_FEST_PAPER->paper_time ?? '',
                'per_question_marks' => $QB_FEST_PAPER->per_question_marks ?? 0,
                'paper_term' => $QB_FEST_PAPER->paper_term ?? '',
                'paper_count' => $QB_FEST_PAPER->paper_count ?? 0,
                'deleted_by' => Auth::user()->emp_id ?? '',
                'deleted_at' => Carbon::now()   // Default to empty string if null
            ]);
            $QB_FEST_PAPER_DETAILS = DB::table('QB_FEST_PAPER_DETAILS')->where('QB_FEST_PAPER_ID', $QB_FEST_PAPER->id)->get();

            if (count($QB_FEST_PAPER_DETAILS) > 0) {
                foreach ($QB_FEST_PAPER_DETAILS as $val) {
                    DB::tabletable('FESTPAPERDETAILSBKHISTORY')->insert([
                        'ID' => $val->ID ?? null,
                        'CLO' => $val->CLO ?? null,
                        'QB_FEST_PAPER_ID' => $val->QB_FEST_PAPER_ID ?? null,
                        'DIFFICULTY_INDEX_1' => $val->DIFFICULTY_INDEX_1 ?? null,
                        'Q_MARK_1' => $val->Q_MARK_1 ?? null,
                        'DIFFICULTY_INDEX_2' => $val->DIFFICULTY_INDEX_2 ?? null,
                        'Q_MARK_2' => $val->Q_MARK_2 ?? null,
                        'DIFFICULTY_INDEX_3' => $val->DIFFICULTY_INDEX_3 ?? null,
                        'Q_MARK_3' => $val->Q_MARK_3 ?? null,
                        'CLO_ROW_TOTAL_MARKS' => $val->CLO_ROW_TOTAL_MARKS ?? null,
                        'CREATED_AT' => $val->CREATED_AT ?? now(),
                        'UPDATED_AT' => $val->UPDATED_AT ?? now(),
                        'TOPIC_NAME' => $val->TOPIC_NAME ?? null,
                        'OFFER_NO' => $val->OFFER_NO ?? null,
                        'FOP_TOPIC_IDS' => $val->FOP_TOPIC_IDS ?? null,
                        'FOP_TOPIC_WISE_NUMBER_OF_QUESTIONS' => $val->FOP_TOPIC_WISE_NUMBER_OF_QUESTIONS ?? null,
                        'ROW_SELECTED_TERM' => $val->ROW_SELECTED_TERM ?? null,
                    ]);
                }
            }

            $qb_paper_questions_fest = DB::table('qb_paper_questions_fest')->where('QB_FEST_PAPER_ID', $QB_FEST_PAPER->id)->get();

            if (count($qb_paper_questions_fest) > 0) {
                foreach ($qb_paper_questions_fest as $value2) {
                    DB::tabletable('PAPERQUESTIONSFESTBKHISTORY')->insert([
                        'ID' => $value2->id,
                        'QB_FEST_PAPER_DETAIL_ID' => $value2->QB_FEST_PAPER_DETAIL_ID,
                        'QB_FEST_PAPER_ID' => $value2->QB_FEST_PAPER_ID,
                        'QB_QUESTIONS_FEST_ID' => $value2->QB_QUESTIONS_FEST_ID,
                        'PROGRAM_ID' => $value2->PROGRAM_ID,
                        'FACULTY_ID' => $value2->FACULTY_ID,
                        'COURSE_ID' => $value2->COURSE_ID,
                        'TOPIC_NAME' => $value2->TOPIC_NAME,
                        'OFFER_NO' => $value2->OFFER_NO,
                        'BOOK_REFERENCE' => $value2->BOOK_REFERENCE,
                        'DIFFICULTY_INDEX' => $value2->DIFFICULTY_INDEX,
                        'COGINITIVE_LEVEL' => $value2->COGINITIVE_LEVEL,
                        'IMPORTANCE' => $value2->IMPORTANCE,
                        'CREATED_AT' => now(),
                        'UPDATED_AT' => now(),
                        'CLO' => $value2->CLO,
                        'SAME_QUESTION_MARKS' => $value2->SAME_QUESTION_MARKS,
                        'TOPIC_ID' => $value2->TOPIC_ID,
                        'QUESTION' => $value2->QUESTION
                    ]);
                }
            }
        } else {

            return response()->json(['success' => false, 'message' => 'No record found!']);
        }

        if (count($QB_FEST_PAPER) > 0) {
            try {
                // Insert data directly into your table

                return response()->json(['success' => true, 'message' => 'Record inserted successfully', 'data' => $newRecord]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Error inserting record', 'error' => $e->getMessage()]);
            }
        } else {

            return response()->json(['success' => false, 'message' => 'No record found!']);
        }
    }

    //========================= delete action of q-bank for system depart start ====================================
    //========================= export with offer number action of q-bank for system depart start ===================================
    public function expoter_screen_qbnk_list()
    {
        return view('qbank.export.export-offer');
    }

    // public function exportDataQB_bankdata($offer_no)
    // {
    //     // Fetch questions and answers based on offer_no

    //     $questions = DB::table('qb_questions_fest')
    //         ->leftJoin('qb_answers_fest', 'qb_answers_fest.q_id', '=', 'qb_questions_fest.id')
    //         ->where('qb_questions_fest.offer_no', '=', $offer_no)
    //         ->select(
    //             'qb_questions_fest.id as question_id',
    //             'qb_questions_fest.question as question',
    //             'qb_questions_fest.offer_no as offer_no',
    //             'qb_questions_fest.difficulty_index as difficulty_index',
    //             'qb_questions_fest.coginitive_level as coginitive_level',
    //             'qb_questions_fest.importance as importance',
    //             'qb_questions_fest.q_marks as q_marks',
    //             'qb_answers_fest.id as ans_id',
    //             'qb_answers_fest.q_id as ans_q_id',
    //             'qb_answers_fest.opt1',
    //             'qb_answers_fest.opt1_status',
    //             'qb_answers_fest.opt2',
    //             'qb_answers_fest.opt2_status',
    //             'qb_answers_fest.opt3',
    //             'qb_answers_fest.opt3_status',
    //             'qb_answers_fest.opt4',
    //             'qb_answers_fest.opt4_status',
    //             'qb_answers_fest.opt5',
    //             'qb_answers_fest.opt5_status',
    //         )
    //         ->orderBy('qb_questions_fest.difficulty_index', 'desc')
    //         ->get();

    //     if ($questions->isEmpty()) {
    //         return response()->json(['success' => false]);
    //     }

    //     // Prepare data for export

    //     // Save export activity in who_is_exporter_qb table
    //     $user = Auth::user();
    //     DB::table('who_is_exporter_qb')->insert([
    //         'emp_id' => $user->emp_id, // Assuming user is logged in
    //         'emp_name' => $user->emp_name,
    //         'offer_no' => $offer_no,
    //         'export_time' => now(),
    //     ]);

    //     return response()->json(['success' => true, 'records' => $questions]);
    // }

    public function exportDataQB_bankdata($offer_no)
    {
        $questionsExist = DB::table('qb_questions_fest')
            ->where('offer_no', $offer_no)
            ->exists();

        if (!$questionsExist) {
            return response()->json(['success' => false, 'message' => 'No records found.']);
        }

        // Save exporter info
        $user = Auth::user();
        DB::table('who_is_exporter_qb')->insert([
            'emp_id' => $user->emp_id,
            'emp_name' => $user->emp_name,
            'offer_no' => $offer_no,
            'export_time' => now(),
        ]);

        // Return success for SweetAlert
        return response()->json(['success' => true, 'file' => route('downloadExport', ['offer_no' => $offer_no])]);
    }

    public function downloadExport($offer_no)
    {
        return Excel::download(new QBExport($offer_no), "{$offer_no}_data.xlsx");
    }


    //=========================  export with offer number action of q-bank for system depart end ====================================
    //=========================  cordinoter multiple status change ====================================

    public function updateFestQuestionMultipleStatus(Request $request)
    {
        try {
            $ids = $request->input('ids');
            $status = $request->input('status');

            // Validate input parameters
            if (empty($ids) || !isset($status)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid input, ids or status not provided!'
                ], 400);
            }

            // Optional: Validate that the status is one of the acceptable values
            $validStatuses = ['Approved', 'Reverted', 'Archived']; // Add any other statuses if necessary
            if (!in_array($status, $validStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid status value provided!'
                ], 400);
            }

            // Proceed with updating the status
            DB::table('qb_questions_fest')
                ->whereIn('id', $ids)
                ->where('status', '<>', 'Archived')  // Ensure it's not already archived
                ->where('status', '<>', 'Approved')  // Ensure it's not already approved
                ->update([
                    'status' => $status,
                    'edit_time' => $status == 'Reverted' ? Carbon::now() : DB::raw('edit_time'),  // Only update edit_time if 'Reverted'
                    'created_at' => $status == 'Reverted' ? Carbon::now() : DB::raw('created_at'),  // Keep created_at unchanged unless 'Reverted'
                    'UPDATED_BY' => Auth::user()->emp_id  // Use the logged-in user's emp_id
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Question status updated successfully!'
            ]);
        } catch (\Exception $e) {
            // If something goes wrong, return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update question status!',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    //=========================  VC Sahab Question Count course wise teacher wise start ====================================
    public function vsSahabQuestionCountCourseAndTeacherWise()
    {

        $rankedQuestions = DB::select(DB::raw('
                WITH RankedQuestions AS (
                    SELECT
                        QB_QUESTIONS_FEST.offer_no,
                        QB_QUESTIONS_FEST.faculty_id,
                        QB_QUESTIONS_FEST.course_id,
                        QB_QUESTIONS_FEST.user_id,
                        employees.emp_id,
                        employees.emp_name,
                        faculties.faculty_short_name,
                        courses.course_code,
                        courses.course_title,
                        COUNT(*) AS no_of_question_count,
                        ROW_NUMBER() OVER (
                            PARTITION BY QB_QUESTIONS_FEST.course_id, QB_QUESTIONS_FEST.user_id
                            ORDER BY COUNT(*) DESC
                        ) AS row_num
                    FROM QB_QUESTIONS_FEST
                    LEFT JOIN employees ON employees.emp_id = QB_QUESTIONS_FEST.user_id
                    LEFT JOIN faculties ON faculties.faculty_id = QB_QUESTIONS_FEST.faculty_id
                    LEFT JOIN courses ON courses.course_id = QB_QUESTIONS_FEST.course_id
                    GROUP BY
                        QB_QUESTIONS_FEST.offer_no,
                        QB_QUESTIONS_FEST.faculty_id,
                        QB_QUESTIONS_FEST.course_id,
                        QB_QUESTIONS_FEST.user_id,
                        employees.emp_id,
                        employees.emp_name,
                        faculties.faculty_short_name,
                        courses.course_code,
                        courses.course_title
                )
                SELECT *
                FROM RankedQuestions
                WHERE row_num = 1
                ORDER BY no_of_question_count DESC
            '));

        // dd($rankedQuestions);
        return view('qbank.vc-sahab.question-count-list', ['rankedQuestions' => $rankedQuestions]);
    }
    //=========================  VC Sahab Question Count course wise teacher wise end ====================================


    // ========================== bankpaymentforfinanceUser ================

    function bankpaymentforfinanceUserView()
    {
        $emp_code = auth()->user()->emp_id;
        if ($emp_code == '1005152') {
            return view('qbank.questions.testing.testig_question_fest', []);
        } else {
            return view('acl_old_new.access_denied');
        }
    }




    public function bankpaymentforfinanceUser(Request $request)
    {
        $emp_code = auth()->user()->emp_id;
        if ($emp_code == '1005152') {


            $columns = [
                'online_paper_sub_log.emp_id',
                'employees.emp_name',
                'online_paper_sub_log.created_at',
                'online_paper_sub_log.course_title',
                'online_paper_sub_log.activity',
                'online_paper_sub_log.paper_type',
                'online_paper_sub_log.ip',
                'online_paper_sub_log.sys_name',
                'online_paper_sub_log.action',
                'online_paper_sub_log.page_name'
            ];

            $query = DB::table('online_paper_sub_log')
                ->leftJoin('employees', 'online_paper_sub_log.emp_id', '=', 'employees.emp_id')
                ->select(
                    'online_paper_sub_log.emp_id',
                    'employees.emp_name',
                    'online_paper_sub_log.created_at',
                    'online_paper_sub_log.course_title',
                    'online_paper_sub_log.activity',
                    'online_paper_sub_log.paper_type',
                    'online_paper_sub_log.ip',
                    'online_paper_sub_log.sys_name',
                    'online_paper_sub_log.action',
                    'online_paper_sub_log.page_name'
                );

            // 👉 Date Filter
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('online_paper_sub_log.created_at', [$request->start_date, $request->end_date]);
            } else {
                $today = now()->startOfDay();
                $tomorrow = now()->copy()->addDay()->endOfDay();
                $query->whereBetween('online_paper_sub_log.created_at', [$today, $tomorrow]);
            }

            // 👉 Search Filter
            $searchValue = $request->input('search.value');
            if (!empty($searchValue)) {
                $query->where(function ($q) use ($searchValue) {
                    $q->where('online_paper_sub_log.emp_id', 'like', '%' . $searchValue . '%')
                        ->orWhere('employees.emp_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.created_at', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.course_title', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.activity', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.paper_type', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.ip', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.sys_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.action', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.page_name', 'like', '%' . $searchValue . '%');
                });
            }

            // 👉 Ordering
            $order = $request->input('order');
            if (!empty($order) && isset($order[0]['column'])) {
                $orderColumnIndex = $order[0]['column'];
                $orderDirection = $order[0]['dir'];
                $orderColumn = $columns[$orderColumnIndex] ?? 'online_paper_sub_log.created_at';
                $query->orderBy($orderColumn, $orderDirection);
            } else {
                $query->orderBy('online_paper_sub_log.created_at', 'desc');
            }

            // 👉 Pagination
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $data = $query->skip($start)->take($length)->get();

            // 👉 Total Records (without filter)
            $totalRecords = DB::table('online_paper_sub_log')->count();

            // 👉 Filtered Records
            $filteredQuery = DB::table('online_paper_sub_log')
                ->leftJoin('employees', 'online_paper_sub_log.emp_id', '=', 'employees.emp_id');

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $filteredQuery->whereBetween('online_paper_sub_log.created_at', [$request->start_date, $request->end_date]);
            } else {
                $filteredQuery->whereBetween('online_paper_sub_log.created_at', [now()->startOfDay(), now()->copy()->addDay()->endOfDay()]);
            }

            if (!empty($searchValue)) {
                $filteredQuery->where(function ($q) use ($searchValue) {
                    $q->where('online_paper_sub_log.emp_id', 'like', '%' . $searchValue . '%')
                        ->orWhere('employees.emp_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.created_at', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.course_title', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.activity', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.paper_type', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.ip', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.sys_name', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.action', 'like', '%' . $searchValue . '%')
                        ->orWhere('online_paper_sub_log.page_name', 'like', '%' . $searchValue . '%');
                });
            }

            $filteredCount = $filteredQuery->count();

            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredCount,
                'data' => $data
            ]);
        } else {
            return view('acl_old_new.access_denied');
        }
    }

    // ===============  bankpaymentforfinanceUser

    public function setup2FA()
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $user = Auth::user();


            $inactive = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }

            $exist = DB::table('dn_exm_pper_2f_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();
            if ($exist) {
                return redirect()->route('f-questions-paper-list-fop-examination')->with('success', '2FA Enabled Successfully');
            }
            $google2fa = new BaseGoogle2FA();
            $google2faQr = new Google2FA();

            $secretKey = $google2fa->generateSecretKey();

            $inlineUrl = $google2faQr->getQRCodeInline(
                'Generation FOP P' . Carbon::now(),
                $user->emp_name ?? $user->official_email,
                $secretKey
            );
            // dd($inlineUrl);

            return view('qbank.modules.sub-modules.setup', compact('secretKey', 'inlineUrl'));
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function enable2FA(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'secret' => 'required',
            'otp' => 'required',
        ]);
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $user = Auth::user();
            $google2fa = new Google2FA();
            $valid = $google2fa->verifyKey($request->secret, $request->otp, 2);
            // $valid = $google2fa->verifyKey($secret, $request->otp, 2); // 2 time window
            // dd($valid);
            if ($valid) {

                DB::table('dn_exm_pper_2f_emp')->insert(
                    [
                        'emp_id' => $user->emp_id,
                        'google2fa_secret' => $request->secret,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'DNWCLUE_VERIFIED_AT' => Carbon::now(),
                        'status' => 1,
                        // ← ye field value bhi set kardo
                    ]
                );

                return redirect()->route('f-questions-paper-list-fop-examination')->with('success', '2FA Enabled Successfully');
            }

            return back()->withErrors(['otp' => 'Invalid OTP']);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function showOtpForm(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            return view('qbank.modules.sub-modules.verify', $request->all());
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);
        $google2fa = new Google2FA();


        $getKey = DB::table('dn_exm_pper_2f_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();
        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

        if ($valid) {
            // Redirect to actual download route
            return redirect()->route('paper-fop-Paper-Download', [
                'id' => $request->id,
                'program' => $request->program,
                'faculty' => $request->faculty,
                'offer_no' => $request->offer_no,
                'course_title' => $request->course_title,
            ]);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }





    public function setup2FA_fg()
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $user = Auth::user();
            $inactive = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }

            $exist = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();


            if ($exist) {
                return redirect()->route('f-questions-paper-list-fest-examination')->with('success', '2FA Enabled Successfully');
            }
            $google2fa = new BaseGoogle2FA();
            $google2faQr = new Google2FA();

            $secretKey = $google2fa->generateSecretKey();

            $inlineUrl = $google2faQr->getQRCodeInline(
                'Generation Paper 69229' . Carbon::now(),
                $user->emp_name ?? $user->official_email,
                $secretKey
            );
            // dd($inlineUrl);

            return view('qbank.modules.sub-modules.setup_fg', compact('secretKey', 'inlineUrl'));
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function enable2FA_fg(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'secret' => 'required',
            'otp' => 'required',
        ]);
        $user = Auth::user();
        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($request->secret, $request->otp, 2);
        // $valid = $google2fa->verifyKey($secret, $request->otp, 2); // 2 time window
        // dd($valid);
        if ($valid) {

            DB::table('dn_exm_pper_2f_fg_emp')->insert(
                [
                    'emp_id' => $user->emp_id,
                    'google2fa_secret' => $request->secret,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'DNWCLUE_VERIFIED_AT' => Carbon::now(),
                    'status' => 1,
                    // ← ye field value bhi set kardo
                ]
            );

            return redirect()->route('f-questions-paper-list-fest-examination')->with('success', '2FA Enabled Successfully');
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    public function showOtpForm_fg(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }

            return view('qbank.modules.sub-modules.verify_fg', $request->all());
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function verifyOtp_fg(Request $request)
    {
        //    dd('check2');
        $request->validate(['otp' => 'required']);
        $google2fa = new Google2FA();


        $getKey = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();
        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

        if ($valid) {
            // Redirect to actual download route
            return redirect()->route('paper-fest-Paper-Download', [
                'id' => $request->id,
                'program' => $request->program,
                'faculty' => $request->faculty,
                'offer_no' => $request->offer_no,
                'course_title' => $request->course_title,
            ]);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }






    public function setup2FA_sub()
    {

        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $user = Auth::user();
            $inactive = DB::table('dn_exm_pper_2f_fg_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }

            $exist = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();


            if ($exist) {
                return redirect()->route('f-questions-paper-list-fop-examination-subjective')->with('success', '2FA Enabled Successfully');
            }
            $google2fa = new BaseGoogle2FA();
            $google2faQr = new Google2FA();

            $secretKey = $google2fa->generateSecretKey();
            // dd($secretKey );
            $inlineUrl = $google2faQr->getQRCodeInline(
                'Generation FOP Subjective' . Carbon::now(),
                $user->emp_name ?? $user->official_email,
                $secretKey
            );


            return view('qbank.modules.sub-modules.setup_sub', compact('secretKey', 'inlineUrl'));
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function enable2FA_sub(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            // dd($request->all());
            $request->validate([
                'secret' => 'required',
                'otp' => 'required',
            ]);
            $user = Auth::user();
            $google2fa = new Google2FA();
            $valid = $google2fa->verifyKey($request->secret, $request->otp, 2);
            // $valid = $google2fa->verifyKey($secret, $request->otp, 2); // 2 time window
            // dd($valid);
            if ($valid) {

                DB::table('dn_exm_pper_2f_sub_emp')->insert(
                    [
                        'emp_id' => $user->emp_id,
                        'google2fa_secret' => $request->secret,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'DNWCLUE_VERIFIED_AT' => Carbon::now(),
                        'status' => 1,
                        // ← ye field value bhi set kardo
                    ]
                );

                return redirect()->route('f-questions-paper-list-fop-examination-subjective')->with('success', '2FA Enabled Successfully');
            }

            return back()->withErrors(['otp' => 'Invalid OTP']);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function showOtpForm_sub(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            return view('qbank.modules.sub-modules.verify_sub', $request->all());
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function verifyOtp_sub(Request $request)
    {
        $request->validate(['otp' => 'required']);
        $google2fa = new Google2FA();


        $getKey = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();
        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

        if ($valid) {
            // Redirect to actual download route
            return redirect()->route('paper-fop-Paper-subjective-Download', [
                'id' => $request->id,
                'program' => $request->program,
                'faculty' => $request->faculty,
                'offer_no' => $request->offer_no,
                'course_title' => $request->course_title,
            ]);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }



    public function showOtpForm_sub_urdu(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            return view('qbank.modules.sub-modules.verify_sub_urdu', $request->all());
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function verifyOtp_sub_urdu(Request $request)
    {
        // dd( $request->all());
        $request->validate(['otp' => 'required']);
        $google2fa = new Google2FA();

        $id = $request->id ?? '';
        $getKey = DB::table('dn_exm_pper_2f_sub_emp')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();
        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

        if ($valid) {
            return view('qbank.papers.paper-fest.papers_examination_list_fop_subjective', [
                'id' => $id,
                'shouldPrint' => true,
                'program' => $request->program,
                'faculty' => $request->faculty,
                'offer_no' => $request->offer_no,
                'course_title' => $request->course_title
            ]);
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }


    // =========================================== SA-Kyob Replica Exam work  start ===================================

    function qbank_exam_assigned_courses_lis()
    {

        // $studentId =  'auth se get kerna hai student Id'

        $studentId = isset($studentId) ? base64_decode($studentId) : '';
        // $offer_no = isset($offer_no) ? base64_decode($offer_no) : '';
        $studentId = '692-2023';
        // $getOffer_no_with_info = DB::table('qb_fest_paper')
        //     ->select(
        //         'qb_fest_paper.*',
        // 'programs.program_short_name as programs_program_short_name',
        // 'courses.course_id as courses_course_id',
        // 'courses.course_code as courses_course_code',
        // 'courses.course_title as courses_course_title',
        // 'faculties.faculty_short_name as faculties_faculty_short_name',
        // 'active_offerings.offer_type as active_offerings_offer_type'
        //     )
        //     ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'qb_fest_paper.course_id')
        //     ->leftJoin('courses', 'courses.course_id', '=', 'qb_fest_paper.course_id')
        //     ->leftJoin('programs', 'programs.program_id', '=', 'qb_fest_paper.program_id')
        //     ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_fest_paper.faculty_id')
        //     // ->whereIn('qb_fest_paper.faculty_id', [2, 1, 6])
        //     ->where(function ($query) {
        //         $query->whereIn('qb_fest_paper.faculty_id', [2, 1, 6])
        //             ->orWhere(function ($query) {
        //                 $query->where('qb_fest_paper.faculty_id', 5)
        //                     ->where('qb_fest_paper.program_id', 15);
        //             });
        //     })
        //     ->where('qb_fest_paper.offer_no', $offer_no)
        //     ->distinct('qb_fest_paper.id')
        //     ->get();
        $getAssigned_course_list = DB::table('sa_qb_exam_assigned_student_teacher_courses')
            ->select(
                'id',
                'sa_qb_exam_assigned_student_teacher_courses.student_id',
                'sa_qb_exam_assigned_student_teacher_courses.teacher_id',
                'sa_qb_exam_assigned_student_teacher_courses.semester_id',
                'sa_qb_exam_assigned_student_teacher_courses.project_id',
                'sa_qb_exam_assigned_student_teacher_courses.faculty_id',
                'sa_qb_exam_assigned_student_teacher_courses.program_id',
                'sa_qb_exam_assigned_student_teacher_courses.offer_no',
                'sa_qb_exam_assigned_student_teacher_courses.status',
                'sa_qb_exam_assigned_student_teacher_courses.entry_user',
                'sa_qb_exam_assigned_student_teacher_courses.updated_by_user',
                'sa_qb_exam_assigned_student_teacher_courses.offer_id',
                'sa_qb_exam_assigned_student_teacher_courses.base_offer_id',
                'sa_qb_exam_assigned_student_teacher_courses.class_code_id',
                'sa_qb_exam_assigned_student_teacher_courses.course_id',
                'sa_qb_exam_assigned_student_teacher_courses.base_course_id',
                'sa_qb_exam_assigned_student_teacher_courses.student_exam_room',
                'sa_qb_exam_assigned_student_teacher_courses.mid_attendance_status',
                'sa_qb_exam_assigned_student_teacher_courses.final_attendance_status',
                'sa_qb_exam_assigned_student_teacher_courses.mid_admitcard_status',
                'sa_qb_exam_assigned_student_teacher_courses.mid_admitcard_user',
                'sa_qb_exam_assigned_student_teacher_courses.final_admitcard_user',
                'sa_qb_exam_assigned_student_teacher_courses.mid_admitcard_verify',
                'sa_qb_exam_assigned_student_teacher_courses.final_admitcard_verify',
                'sa_qb_exam_assigned_student_teacher_courses.for_student_hide_show_status',
                'sa_qb_exam_assigned_student_teacher_courses.for_teacher_hide_show_status',
                'sa_qb_exam_assigned_student_teacher_courses.for_exam_final_hide_show_status',
                'sa_qb_exam_assigned_student_teacher_courses.edit_time',
                'sa_qb_exam_assigned_student_teacher_courses.created_at',
                'sa_qb_exam_assigned_student_teacher_courses.updated_at',
                'sa_qb_exam_assigned_student_teacher_courses.teacher',
                'programs.program_short_name as programs_program_short_name',
                'courses.course_id as courses_course_id',
                'courses.course_code as courses_course_code',
                'courses.course_title as courses_course_title',
                'faculties.faculty_short_name as faculties_faculty_short_name',
                'active_offerings.offer_type as active_offerings_offer_type'

            )
            ->leftJoin('active_offerings', 'active_offerings.course_id', '=', 'sa_qb_exam_assigned_student_teacher_courses.course_id')
            ->leftJoin('courses', 'courses.course_id', '=', 'sa_qb_exam_assigned_student_teacher_courses.course_id')
            ->leftJoin('programs', 'programs.program_id', '=', 'sa_qb_exam_assigned_student_teacher_courses.program_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'sa_qb_exam_assigned_student_teacher_courses.faculty_id')

            // ->where('sa_qb_exam_assigned_student_teacher_courses.offer_no', $offer_no)
            ->where('sa_qb_exam_assigned_student_teacher_courses.student_id', $studentId)
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_student_hide_show_status', '1')
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_teacher_hide_show_status', '1')
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_exam_final_hide_show_status', '1')
            ->get();

        // dd($getAssigned_course_list);


        if (isset($getAssigned_course_list)) {

            return view('qbank.papers.exam.assigned_course_list_teacher_and_student', ['getAssigned_course_list' => $getAssigned_course_list, 'offer_no' => $studentId]);
        } else {
            return view('qbank.papers.exam.assigned_course_list_teacher_and_student', ['getAssigned_course_list' => [], 'offer_no' => '']);
        }
    }


    public function generate_qbank_quiz_sa($student_id, $offerNo)
    {
        // Check if student is registered for this offer
        // $student_id = '';
        $isRegistered = DB::table('sa_qb_exam_assigned_student_teacher_courses')
            ->where('student_id', $student_id)
            ->where('offer_no', $offerNo)
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_student_hide_show_status', '1')
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_teacher_hide_show_status', '1')
            ->where('sa_qb_exam_assigned_student_teacher_courses.for_exam_final_hide_show_status', '1')
            ->exists();
        // dd(    $isRegistered);
        if (!$isRegistered) {
            return response()->json(['error' => 'You are not registered for this course'], 403);
        }

        // Get 50 random questions for this offer_no
        $questions = DB::table('qb_questions_fest')
            ->where('offer_no', $offerNo)
            ->whereNotIn('status', ['Archived', 'Reverted'])
            ->inRandomOrder()
            ->limit(50)
            // ->limit($numQuestions)
            ->get();


        $questions = DB::table('qb_questions_fest')
            ->join('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
            ->where('qb_questions_fest.OFFER_NO', $offerNo)
            ->select(
                'qb_questions_fest.ID',
                'qb_questions_fest.question',
                'qb_answers_fest.opt1',
                'qb_answers_fest.opt1_status',
                'qb_answers_fest.opt2',
                'qb_answers_fest.opt2_status',
                'qb_answers_fest.opt3',
                'qb_answers_fest.opt3_status',
                'qb_answers_fest.opt4',
                'qb_answers_fest.opt4_status',
                'qb_answers_fest.opt5',
                'qb_answers_fest.opt5_status'
            )
            ->inRandomOrder()
            ->limit(50)
            ->get();
        // sa_q_bank_quiz_attempts

        // dd(count($questions) );

        // Create a new quiz entry
        $quizId = DB::table('sa_qbank_quizzes')->insertGetId([
            'student_id' => $student_id,
            'offer_no' => $offerNo,
            'total_questions' => count($questions),
            'time_limit' => 120,
            'is_completed' => 0,
            'created_at' => now()

        ]);



        // dd($quizId);
        // Insert questions into quiz_questions table with shuffled options
        foreach ($questions as $question) {
            $options = [
                ['text' => $question->opt1, 'status' => $question->opt1_status],
                ['text' => $question->opt2, 'status' => $question->opt2_status],
                ['text' => $question->opt3, 'status' => $question->opt3_status],
                ['text' => $question->opt4, 'status' => $question->opt4_status],
                ['text' => $question->opt5, 'status' => $question->opt5_status]
            ];

            $options = array_filter($options, fn($opt) => !empty($opt['text']));

            // Shuffle options
            shuffle($options);

            // Convert to JSON for storage
            $shuffledOptions = json_encode($options);

            DB::table('sa_qbank_quiz_questions')->insert([
                'quiz_id' => $quizId,
                'question_id' => $question->id,
                'option_order' => $shuffledOptions,
                'created_at' => now()
            ]);

            // $shuffledOptions = json_encode(Arr::shuffle($options));

            // DB::table('sa_qbank_quiz_questions')->insert([
            //     'quiz_id' => $quizId,
            //     'question_id' => $question->id,
            //     'option_order' => $shuffledOptions,
            //     'created_at' => now()
            // ]);
        }

        $quiz = DB::table('sa_qbank_quizzes')->where('id', $quizId)->first();

        // Retrieve the questions associated with the quiz
        $questions = DB::table('sa_qbank_quiz_questions')
            ->join('qb_questions_fest', 'sa_qbank_quiz_questions.question_id', '=', 'qb_questions_fest.id')
            ->where('sa_qbank_quiz_questions.quiz_id', $quizId)
            ->select('qb_questions_fest.id', 'qb_questions_fest.question', 'sa_qbank_quiz_questions.option_order')
            ->get();

        // Pass the quiz and questions data to the view
        return view('qbank.papers.exam.student_quiz_display', ['questions' => $questions, 'quiz' => $quiz]);

        // return response()->json(['message' => 'Quiz generated successfully', 'quiz_id' => $quizId]);
    }


    public function qbank_quiz_sa_saveAnswer(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'quiz_id' => 'required',
            'answers' => 'required|array',
            'answers.*' => 'required|integer',
        ]);

        // Process the answers
        foreach ($request->answers as $questionId => $selectedOption) {
            // Retrieve the question and its correct answer
            $question =

                DB::table('qb_questions_fest')
                ->join('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
                ->where('qb_questions_fest.id', $questionId)
                ->select(
                    'qb_questions_fest.id',
                    'qb_questions_fest.offer_no',
                    'qb_questions_fest.question',
                    'qb_answers_fest.opt1',
                    'qb_answers_fest.opt1_status',
                    'qb_answers_fest.opt2',
                    'qb_answers_fest.opt2_status',
                    'qb_answers_fest.opt3',
                    'qb_answers_fest.opt3_status',
                    'qb_answers_fest.opt4',
                    'qb_answers_fest.opt4_status',
                    'qb_answers_fest.opt5',
                    'qb_answers_fest.opt5_status'
                )
                ->first();
            $correctAnswer = null;

            for ($i = 1; $i <= 5; $i++) {
                if ($question->{"opt{$i}_status"} == 1) {
                    $correctAnswer = $i;
                    break;
                }
            }

            // Determine if the selected option is correct
            $isCorrect = ($selectedOption == $correctAnswer) ? 1 : 0;

            // Save the attempt
            DB::table('sa_q_bank_quiz_attempts')->insert([
                'student_id' => $request->student_id,
                'question_id' => $questionId,
                'selected_option' => $selectedOption,
                'is_correct' => $isCorrect,
                'offer_no' => $question->offer_no,
                'created_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Answers saved successfully']);
    }

    public function qbank_quiz_sa_generate_detailed_report($quizId)
    {
        // Fetch the quiz details
        $quiz = DB::table('sa_qbank_quizzes')->where('id', $quizId)->first();

        // dd('check');
        // Fetch the questions and their options
        $questions = DB::table('sa_qbank_quiz_questions')
            ->join('qb_questions_fest', 'sa_qbank_quiz_questions.question_id', '=', 'qb_questions_fest.id')
            ->where('sa_qbank_quiz_questions.quiz_id', $quizId)
            ->select('qb_questions_fest.id as question_id', 'qb_questions_fest.question', 'sa_qbank_quiz_questions.option_order')
            ->get();

        // Fetch the user's attempts
        $attempts = DB::table('sa_q_bank_quiz_attempts')
            ->where('quiz_id', $quizId)
            ->get();
        // dd(  $attempts);
        // Process the attempts to match them with questions
        $totalCorrect = $attempts->where('is_correct', 1)->count();
        $totalIncorrect = $attempts->where('is_correct', 0)->count();
        $attemptsByQuestion = [];
        foreach ($attempts as $attempt) {
            $attemptsByQuestion[$attempt->question_id][] = $attempt;
        }

        return view('qbank.papers.exam.quiz_report', [
            'attemptsByQuestion' => $attemptsByQuestion,
            'questions' => $questions,
            'quiz' => $quiz,
            'attempts' => $attempts,
            'totalCorrect' => $totalCorrect,
            'totalIncorrect' => $totalIncorrect
        ]);
    }



    // =========================================== SA-Kyob Replica Exam work  end =====================================


    // ==============================emp locked =====================
    public function emp_block_List($slug)
    {

        $emp_code = auth()->user()->emp_id;
        $pageNo = '10580';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {


            $allowedSlugs = ['1168', '1E09', 'D8B', 'D12'];

            // Convert input to uppercase for case-insensitive match
            $slug = strtoupper($slug);

            if (!in_array($slug, $allowedSlugs)) {
                return view('acl_old_new.access_denied');
            }
            $get_emp_block_list = DB::table('employees')
                ->leftjoin('faculties', 'faculties.faculty_id', '=', 'employees.faculty_id')
                ->leftjoin('projects', 'projects.project_id', '=', 'employees.project_id')
                // ->leftjoin('login_attemps', 'login_attemps.emp_id', '=', 'employees.emp_id')
                ->where('employees.is_blocked', '1')
                ->where('employees.emp_status', 'Active')
                // ->where('employees.salary_status', 'Active')
                ->get();
            // dd($get_emp_block_list);
            return view('qbank.emp_block_list', ['data' => $get_emp_block_list]);
        } else {
            return view('acl_old_new.access_denied');
        }
    }

    public function blockToggle(Request $request)
    {
        $emp_code = auth()->user()->emp_id;
        $pageNo = '10581';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            // dd($request->all());
            DB::table('employees')->where('emp_id', $request->emp_id)
                ->update(['is_blocked' => $request->is_blocked]);

            return response()->json(['success' => true]);
        } else {
            return view('acl_old_new.access_denied');
        }
    }



    public function blockMultiToggle(Request $request)
    {
        dd('workig on');
        $emp_code = auth()->user()->emp_id;
        $pageNo = '10581';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {

            $ids = $request->input('ids');
            // dd( $ids);
            if (!empty($ids)) {
                try {
                    DB::beginTransaction();
                    DB::table('employees')
                        ->whereIn('emp_id', $ids)
                        ->update(['is_blocked' => 0]);

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'An error occurred while archiving the questions.'], 500);
                }
            }
            return response()->json(['success' => true]);
        } else {
            return view('acl_old_new.access_denied');
        }
    }




    // public function oldQBQ()
    // {
    //     // dd('workig on');
    //     try {
    //         $secret = DB::table('safaculty_eds')->where('faculty_id', 1)->first();

    //         if (!$secret) {
    //             throw new \Exception('Faculty secret not found!');
    //         }


    //         $qb_questions_fest = DB::table('qb_questions_fest')
    //             ->where('faculty_id', 1)
    //             ->where('program_id', 253)
    //             ->limit(5000)
    //             ->get();


    //         // dd($qb_questions_fest);
    //         foreach ($qb_questions_fest as $q) {
    //             $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

    //             if ($encrypted !== $q->question) {

    //                 DB::table('qb_questions_fest')
    //                     ->where('id', $q->id)
    //                     ->update(['question' => $encrypted]);
    //             }

    //         }

    //         return response()->json(['success' => 'Only non-encrypted questions updated successfully.']);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error encrypting questions:',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function oldQBQ()
    {
        try {
            $secret = DB::table('safaculty_eds')->where('faculty_id', 1)->first();

            if (!$secret) {
                throw new \Exception('Faculty secret not found!');
            }

            // DB::table('qb_questions_fest')
            //     ->where('faculty_id', 1)
            //     ->where('program_id', 253)
            //     ->orderBy('id') // Required for chunkById
            //     ->chunkById(1000, function ($qb_questions_fest) use ($secret) {
            //         foreach ($qb_questions_fest as $q) {
            //             $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

            //             if ($encrypted !== $q->question) {
            //                 DB::table('qb_questions_fest')
            //                     ->where('id', $q->id)
            //                     ->update(['question' => $encrypted]);
            //             }
            //         }
            //     });

            // DB::table('qb_questions_fest')
            //     ->where('faculty_id', 1)
            //     ->where('program_id', 245)
            //     ->whereNull('eds') // ya ->where('eds', 0)
            //     ->orderBy('id')
            //     ->chunkById(5000, function ($qb_questions_fest) use ($secret) {
            //         foreach ($qb_questions_fest as $q) {
            //             $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

            //             if ($encrypted !== $q->question) {
            //                 DB::table('qb_questions_fest')
            //                     ->where('id', $q->id)
            //                     ->update([
            //                         'question' => $encrypted,
            //                         'eds' => 1
            //                     ]);
            //             }
            //         }
            //     });

            $lastId = 0;

            do {
                // Har baar naye 1000 records lo jinki is_encrypted NULL ho aur id lastId se badi ho
                $records = DB::table('qb_questions_fest')
                    ->where('faculty_id', 1)
                    ->where('program_id', 245)
                    ->whereNull('eds')
                    ->where('id', '>', $lastId)
                    ->orderBy('id')
                    ->limit(1000)
                    ->get();

                // Har record ko encrypt karo aur update kar do
                foreach ($records as $q) {
                    $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

                    if ($encrypted !== $q->question) {
                        DB::table('qb_questions_fest')
                            ->where('id', $q->id)
                            ->update([
                                'question' => $encrypted,
                                'eds' => 1
                            ]);
                    }

                    // Last ID update karte jao taake agli baar uske baad ke record milen
                    $lastId = $q->id;
                }
            } while ($records->count() > 0);  // Jab tak record milte rahein, chalta rahe loop



            return response()->json(['success' => 'Only non-encrypted questions updated successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error encrypting questions:',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //    ===================================== question Encription

    // public function oldQBQ_1()
    // {
    //     try {
    //         $secret = DB::table('safaculty_eds')->where('faculty_id', 4)->first();

    //         if (!$secret) {
    //             throw new \Exception('Faculty secret not found!');
    //         }


    //         $lastId = 0;

    //         do {
    //             // Har baar naye 1000 records lo jinki is_encrypted NULL ho aur id lastId se badi ho
    //             $records = DB::table('qb_questions_fop_subjectives')
    //                 ->where('faculty_id', 4)
    //                 ->whereNull('eds')
    //                 ->where('id', '>', $lastId)
    //                 ->orderBy('id')
    //                 ->limit(500)
    //                 ->get();

    //             // Har record ko encrypt karo aur update kar do
    //             foreach ($records as $q) {
    //                 $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

    //                 if ($encrypted !== $q->question) {
    //                     DB::table('qb_questions_fop_subjectives')
    //                         ->where('id', $q->id)
    //                         ->update([
    //                             'question' => $encrypted,
    //                             'eds' => 1
    //                         ]);
    //                 }

    //                 // Last ID update karte jao taake agli baar uske baad ke record milen
    //                 $lastId = $q->id;
    //             }
    //         } while ($records->count() > 0);  // Jab tak record milte rahein, chalta rahe loop



    //         return response()->json(['success' => 'Only non-encrypted questions updated successfully.']);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error encrypting questions:',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // public function oldQBQ_2()
    // {
    //     try {
    //         $secret = DB::table('safaculty_eds')->where('faculty_id', 2)->first();

    //         if (!$secret) {
    //             throw new \Exception('Faculty secret not found!');
    //         }


    //         $lastId = 0;

    //         do {
    //             // Har baar naye 1000 records lo jinki is_encrypted NULL ho aur id lastId se badi ho
    //             $records = DB::table('qb_questions_fest')
    //                 ->where('faculty_id', 2)
    //                 ->whereNull('eds')
    //                 ->where('id', '>', $lastId)
    //                 ->orderBy('id')
    //                 ->limit(1000)
    //                 ->get();

    //             // Har record ko encrypt karo aur update kar do
    //             foreach ($records as $q) {
    //                 $encrypted = NotificationHelper::customNcrypto($q->question, $secret->faculty_no);

    //                 if ($encrypted !== $q->question) {
    //                     DB::table('qb_questions_fest')
    //                         ->where('id', $q->id)
    //                         ->update([
    //                             'question' => $encrypted,
    //                             'eds' => 1
    //                         ]);
    //                 }

    //                 // Last ID update karte jao taake agli baar uske baad ke record milen
    //                 $lastId = $q->id;
    //             }
    //         } while ($records->count() > 0);  // Jab tak record milte rahein, chalta rahe loop



    //         return response()->json(['success' => 'Only non-encrypted questions updated successfully.']);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error encrypting questions:',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }





    // public function oldQBQD()
    // {
    //     try {
    //         $secret = DB::table('SAFACULTY_EDS')
    //             ->where('faculty_id', '4')
    //             ->where('status', '1')
    //             ->first();

    //         if (!$secret) {
    //             throw new \Exception('Faculty secret not found!');
    //         }

    //         $facultySecret = $secret->faculty_no;

    //         $qb_questions_fest = DB::table('qb_questions_fop_subjectives')
    //             ->where('faculty_id', 4)

    //             ->inRandomOrder()
    //             ->limit(10)
    //             ->get();

    //         if ($qb_questions_fest->isEmpty()) {
    //             return response()->json(['message' => 'No encrypted questions found.']);
    //         }

    //         $decryptedQuestions = [];

    //         foreach ($qb_questions_fest as $q) {
    //             $decrypted = NotificationHelper::customEcrypto($q->question, $facultySecret);

    //             $decryptedQuestions[] = [
    //                 'id' => $q->id,
    //                 'encrypted_question' => $q->question,
    //                 'decrypted_question' => $decrypted ?: 'Decryption failed'
    //             ];
    //         }

    //         return response()->json(['questions' => $decryptedQuestions]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error decrypting questions:',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }





    public function fest_questions_list_viewer_hod_by_view()
    {
        $empget = Auth::user();
        $emp_code = auth()->user()->emp_id;

        // Get faculty secret - optimized query
        $facultySecret = DB::table('safaculty_eds')
            ->where('faculty_id', $empget->faculty_id)
            ->where('status', '1')
            ->value('faculty_id') ?? 100000;

        // Get DISTINCT faculty_ids that exist in questions table
        $faculty_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->where('status', '=', 'New')
            ->distinct()
            ->pluck('faculty_id')
            ->toArray();

        // Get DISTINCT program_ids that exist in questions table
        $program_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->where('status', '=', 'New')
            ->whereNotNull('program_id')
            ->distinct()
            ->pluck('program_id')
            ->toArray();

        // Get DISTINCT course_ids that exist in questions table
        $course_ids = DB::table('qb_questions_fest')
            ->where('faculty_id', $facultySecret)
            ->where('status', '=', 'New')
            ->whereNotNull('course_id')
            ->distinct()
            ->pluck('course_id')
            ->toArray();

        // Fetch related data only if IDs exist
        $faculties = DB::table('faculties')->whereIn('faculty_id', $faculty_ids)->get();
        $programs = DB::table('programs')->whereIn('program_id', $program_ids)->get();
        // dd($programs );

        $courses = DB::table('courses')->whereIn('course_id', $course_ids)->get();

        return view('qbank.questions.fest.fest-question-list-viewer-hod-by-teacher', [
            'faculties' => $faculties,
            'programs' => $programs,
            'courses' => $courses,
        ]);
    }

    public function fest_questions_list_viewer_hod_by(Request $request)
    {
        $emp_code = auth()->user()->emp_id;
        $empget = Auth::user();


        $secret = DB::table('safaculty_eds')->where('faculty_id', $empget->faculty_id)->where('status', '1')->first();
        $facultySecret = isset($secret) ? $secret->faculty_id : 100000;
        $facultyNO = isset($secret) ? $secret->faculty_no : 100000;

        $faculty_id = $request->input('faculty_id');
        $program_id = $request->input('program_id');
        $course_id = $request->input('course_id');
        $qTerm = $request->input('q_type_term');


        $columns = [
            'employees.emp_id',
            'employees.emp_name',
            'qb_questions_fest.id',
            'qb_questions_fest.question',
            'qb_questions_fest.status',
            'qb_questions_fest.course_id',
            'qb_questions_fest.program_id',
            'programs.program_short_name',
            'faculties.faculty_short_name',
            'courses.course_title',
        ];

        // Base query
        $query = DB::table('qb_questions_fest')
            ->select(
                'employees.emp_id as empid',
                'employees.emp_name as empName',
                'qb_questions_fest.*',
                'programs.program_id as programid',
                'programs.program_short_name as program_short_name',
                'faculties.faculty_short_name as faculty_short_name',
                'qb_answers_fest.id as answerid',
                'qb_answers_fest.q_id as questionid',
                'qb_answers_fest.opt1 as answeroption1',
                'qb_answers_fest.opt2 as answeroption2',
                'qb_answers_fest.opt3 as answeroption3',
                'qb_answers_fest.opt4 as answeroption4',
                'qb_answers_fest.opt5 as answeroption5',
                'qb_answers_fest.created_at as answer_created_at',
                'qb_answers_fest.opt1_status as optionstatus1',
                'qb_answers_fest.opt2_status as optionstatus2',
                'qb_answers_fest.opt3_status as optionstatus3',
                'qb_answers_fest.opt4_status as optionstatus4',
                'qb_answers_fest.opt5_status as optionstatus5',
                'qb_images_fest.id as imageId',
                'qb_images_fest.question_image_upload as imageName',
                'qb_fop_course_with_topics.course_code as topic_course_code',
                'qb_fop_course_with_topics.topic_name as fop_topic_name',
                'qb_fop_course_with_topics.id as qb_fop_course_with_topic_id',
                'qb_dental_course_with_topics.id as qb_dental_course_with_topic_id',
                'qb_dental_course_with_topics.topic_name as dental_topic_name',
                'qb_fop_course_with_topics.topic_name as topic_course_name',
                'courses.course_title as dental_course_title'
            )
            ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions_fest.program_id')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions_fest.course_id')
            ->leftJoin('qb_fop_course_with_topics', 'qb_fop_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
            ->leftJoin('qb_dental_course_with_topics', 'qb_dental_course_with_topics.id', '=', 'qb_questions_fest.topic_name')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'qb_questions_fest.faculty_id')
            ->leftJoin('qb_images_fest', 'qb_images_fest.id', '=', 'qb_questions_fest.image_id')
            ->leftJoin('qb_answers_fest', 'qb_questions_fest.id', '=', 'qb_answers_fest.q_id')
            ->leftJoin('employees', 'qb_questions_fest.user_id', '=', 'employees.emp_id')
            ->where('qb_questions_fest.faculty_id', $facultySecret)
            ->where('qb_questions_fest.status', '<>', 'Archived')
            ->where('qb_questions_fest.status', '=', 'New')
            ->where('qb_questions_fest.project_id', '=', $empget->project_id);

        if (!empty($faculty_id)) {
            $query->where('qb_questions_fest.faculty_id', $faculty_id);
        }

        if (!empty($program_id)) {
            $query->where('qb_questions_fest.program_id', $program_id);
        }

        if (!empty($course_id)) {
            $query->where('qb_questions_fest.course_id', $course_id);
        }

        // if (!empty($qTerm)) {
        //     if ($qTerm == 'fin_mid_term') {
        //         $query->whereIn('qb_questions_fest.q_type_term', ['FINAL TERM', 'MID TERM']);
        //     } else if($qTerm == 'final') {
        //         $query->whereIn('qb_questions_fest.q_type_term', [ 'FINAL TERM']);
        //     } else if($qTerm == 'mid') {
        //         $query->whereIn('qb_questions_fest.q_type_term', ['MID TERM']);
        //     } else if($qTerm == 'annual') {
        //         $query->whereIn('qb_questions_fest.q_type_term', ['ANNUAL']);
        //     }
        // }
        if (!empty($qTerm)) {
            $map = [
                'fin_mid_term' => ['FINAL TERM', 'MID TERM'],
                'final'        => ['FINAL TERM'],
                'mid'          => ['MID TERM'],
                'annual'       => ['ANNUAL'],
            ];

            if (array_key_exists($qTerm, $map)) {
                $query->whereIn('qb_questions_fest.q_type_term', $map[$qTerm]);
            }
        }


        $searchValue = $request->input('search.value');
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('employees.emp_id', 'like', "%$searchValue%")
                    ->orWhere('employees.emp_name', 'like', "%$searchValue%")
                    ->orWhere('qb_questions_fest.status', 'like', "%$searchValue%")
                    ->orWhere('courses.course_title', 'like', "%$searchValue%")
                    ->orWhere('programs.program_short_name', 'like', "%$searchValue%")
                    ->orWhere('faculties.faculty_short_name', 'like', "%$searchValue%");
            });
        }

        // Ordering
        $order = $request->input('order');
        if (!empty($order) && isset($order[0]['column'])) {
            $orderColumnIndex = $order[0]['column'];
            $orderDirection = $order[0]['dir'];
            $orderColumn = $columns[$orderColumnIndex] ?? 'qb_questions_fest.id';
            $query->orderBy($orderColumn, $orderDirection);
        } else {
            $query->orderBy('qb_questions_fest.id', 'asc');
        }

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $data = $query->skip($start)->take($length)->get();

        foreach ($data as $item) {
            $item->question = NotificationHelper::customEcrypto($item->question, $facultyNO);
        }

        // Total Records
        $totalRecords = DB::table('qb_questions_fest')
            ->where('qb_questions_fest.faculty_id', $facultySecret)
            ->where('status', '=', 'New')
            ->count();

        // Filtered Records
        // $recordsFiltered = $query->count();
        // $recordsFiltered = $data->count();
        // Yeh original query se count lo BEFORE pagination apply karo
        $recordsFiltered = $query->count(); // This should be correct

        // Phir pagination apply karo
        $data = $query->skip($start)->take($length)->get();
        foreach ($data as $item) {
            $item->question = NotificationHelper::customEcrypto($item->question, $facultyNO);
        }

        // dd( $data);

        // Agar phir bhi issue ho to try this:
        if ($recordsFiltered == 0 && count($data) > 0) {
            $recordsFiltered = DB::table('qb_questions_fest')
                ->where('qb_questions_fest.faculty_id', $facultySecret)
                ->where('status', '=', 'New')
                ->count();
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ]);
    }


    public function updateStatus_Hod_by(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|string|in:Approved,Archived',
        ]);

        // Example: Assuming your model is Question
        $updated = DB::table('qb_questions_fest')
            ->where('id', $request->id)
            ->update([
                'status' => $request->status,
                'EDIT_TIME_HOD' => Carbon::now(), // Keep edit_time unchanged unless Reverted
                'UPDATE_BY_HOD' => Auth::user()->emp_id
            ]);

        return response()->json(['success' => $updated]);
    }


    public function bulkUpdateStatus(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
            'status' => 'required|in:Approved,Archived'
        ]);

        try {
            DB::table('qb_questions_fest')
                ->whereIn('id', $request->ids)
                ->update([
                    'status' => $request->status,
                    'EDIT_TIME_HOD' => Carbon::now(), // Keep edit_time unchanged unless Reverted
                    'UPDATE_BY_HOD' => Auth::user()->emp_id
                ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
    }


    public function update_duplicate_status_Hod_by(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'id' => 'required|integer|exists:qb_questions_fest,id', // Validate that the question ID exists in the database
            'status' => 'required|string|in:Approved,Duplicated,Archived' // Ensure that the status is one of these values
        ]);

        try {
            // Find the question by ID
            $question = DB::table('qb_questions_fest')->where('id', $request->id)->first();

            if ($question) {
                DB::table('qb_questions_fest')
                    ->where('id', $request->id)
                    ->update([
                        // 'status' => $request->status,
                        // 'edit_time' => $request->status == 'Reverted' ? Carbon::now() : DB::raw('edit_time'), // Keep edit_time unchanged unless Reverted
                        // 'created_at' => $request->status == 'Reverted' ? Carbon::now() : DB::raw('created_at'),
                        // 'UPDATED_BY' => Auth::user()->emp_id
                        'status' => $request->status,
                        'EDIT_TIME_HOD' => Carbon::now(), // Keep edit_time unchanged unless Reverted
                        'UPDATE_BY_HOD' => Auth::user()->emp_id
                    ]);
                // Update the status field

                return response()->json([
                    'success' => true,
                    'message' => 'Question status updated successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Question not found!'
                ], 404);
            }
        } catch (\Exception $e) {
            // If something goes wrong, return an error response
            return response()->json([
                'success' => false,
                'message' => 'Failed to update question status!',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    // =====================================tp to start===================


    public function setup2FA_tp()
    {

        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $user = Auth::user();
            $inactive = DB::table('dn_tx_pr_twof')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }

            $exist = DB::table('dn_tx_pr_twof')->where('emp_id', Auth::user()->emp_id)->where('status', '1')->first();


            if ($exist) {
                return redirect()->route('paper-coe-status')->with('success', '2FA Enabled Successfully');
            }
            $google2fa = new BaseGoogle2FA();
            $google2faQr = new Google2FA();

            $secretKey = $google2fa->generateSecretKey();
            // dd($secretKey );
            $inlineUrl = $google2faQr->getQRCodeInline(
                'Theory Paper Pdf - ' . Carbon::now(),
                $user->emp_name ?? $user->official_email,
                $secretKey
            );


            return view('qbank.modules.sub-modules.setup_tp', compact('secretKey', 'inlineUrl'));
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function enable2FA_tp(Request $request)
    {
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_tx_pr_twof')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            // dd($request->all());
            $request->validate([
                'secret' => 'required',
                'otp' => 'required',
            ]);
            $user = Auth::user();
            $google2fa = new Google2FA();
            $valid = $google2fa->verifyKey($request->secret, $request->otp, 2);
            // $valid = $google2fa->verifyKey($secret, $request->otp, 2); // 2 time window
            // dd($valid);
            if ($valid) {

                DB::table('dn_tx_pr_twof')->insert(
                    [
                        'emp_id' => $user->emp_id,
                        'google2fa_secret' => $request->secret,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                        'DNWCLUE_VERIFIED_AT' => Carbon::now(),
                        'status' => 1,
                        // ← ye field value bhi set kardo
                    ]
                );

                // return redirect()->route('f-questions-paper-list-fop-examination-subjective')->with('success', '2FA Enabled Successfully');
                return redirect()->route('paper-coe-status')->with('success', '2FA Enabled Successfully');
            }

            return back()->withErrors(['otp' => 'Invalid OTP']);
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }

    public function showOtpForm_tp(Request $request)
    {

        // dd($request->all());
        $emp_code = auth()->user()->emp_id;

        $pageNo = '10488';
        $viewRight = 'Y';
        $empId = $emp_code;

        $employeeRights = DB::table('employee_rights')
            ->where('page_no', $pageNo)
            ->where('view_right', $viewRight)
            ->where('emp_id', $empId)
            ->first();

        // Check if $employeeRights has data
        if (isset($employeeRights)) {
            $inactive = DB::table('dn_tx_pr_twof')->where('emp_id', Auth::user()->emp_id)->where('status', '0')->first();
            if ($inactive) {
                return view('acl_old_new.access_denied_qb');
            }
            return view('qbank.modules.sub-modules.verify_tp', $request->all());
        } else {
            // If no data found
            return view('acl_old_new.access_denied');
        }
    }






    // public function verifyOtp_tp(Request $request)
    // {
    //     $file = $request->cname ? base64_decode($request->cname) : '0000.pdf';

    //     $request->validate(['otp' => 'required']);

    //     $google2fa = new Google2FA();

    //     $getKey = DB::table('dn_tx_pr_twof')
    //         ->where('emp_id', Auth::user()->emp_id)
    //         ->where('status', '1')
    //         ->first();

    //     $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

    //     if ($valid) {
    //         $filePath = public_path('teacher_papers/' .  $file);
    //         //                 $filePath = 'https://ums.hamdard.edu.pk/public/teacher_papers/'. $file;

    //         dd($filePath);

    //         if (!file_exists($filePath)) {
    //             // dd('yaha ander');
    //             return back()->withErrors(['otp' => 'File not found.']);
    //         }
    //         // Logging before response is returned
    //         $localIP = $_SERVER["REMOTE_ADDR"];
    //         $clientIP = gethostbyaddr($request->ip());
    //         $download_date = now();

    //         DB::table('online_paper_sub_log')->insert([
    //             'EMP_ID'         => Auth::user()->emp_id,
    //             'OFFER_TYPE'     => $request->offer_type,
    //             'OFFER_NO'       => $request->offer_no,
    //             'COURSE_TITLE'   => $request->course_title,
    //             'ACTIVITY'       => 'verify by otp -- ' . $file,
    //             'UPLOADED_DATE'  => $download_date,
    //             'PAPER_TYPE'     => $request->paper_type,
    //             'IP'             => $localIP,
    //             'SYS_NAME'       => $clientIP,
    //             'ACTION'         => 'Download',
    //             'PAGE_NAME'      => 'Examination',
    //             'CREATED_AT'     => Carbon::now(),
    //         ]);

    //         // Now return the download response
    //         return response()->download($filePath);
    //     }

    //     return back()->withErrors(['otp' => 'Invalid OTP']);
    // }

    public function verifyOtp_tp(Request $request)
    {
        $file = $request->cname ? base64_decode($request->cname) : '0000.pdf';
        $request->validate(['otp' => 'required']);

        $google2fa = new Google2FA();
        $getKey = DB::table('dn_tx_pr_twof')
            ->where('emp_id', Auth::user()->emp_id)
            ->where('status', '1')
            ->first();

        $valid = $google2fa->verifyKey($getKey->google2fa_secret, $request->otp, 2);

        if ($valid) {
            // ✅ Remote file URL

            // $fileUrl =  public_path('teacher_papers/' .  $file);
            $fileUrl = 'https://ums.hamdard.edu.pk/public/teacher_papers/' . $file;

            try {
                // ✅ Fetch file using HTTP
                // $response = Http::timeout(30)->get($fileUrl);
                $response = Http::withOptions(['verify' => false])->timeout(20)->get($fileUrl);


                if (!$response->successful()) {
                    return back()->withErrors(['otp' => 'File could not be downloaded from remote server.']);
                }

                // ✅ Save to temporary file
                $tempFile = tempnam(sys_get_temp_dir(), 'download_');
                file_put_contents($tempFile, $response->body());

                // ✅ Log the download action
                $localIP = $_SERVER["REMOTE_ADDR"];
                $clientIP = gethostbyaddr($request->ip());
                $download_date = now();

                DB::table('online_paper_sub_log')->insert([
                    'EMP_ID' => Auth::user()->emp_id,
                    'OFFER_TYPE' => $request->offer_type,
                    'OFFER_NO' => $request->offer_no,
                    'COURSE_TITLE' => $request->course_title,
                    'ACTIVITY' => 'verify by otp -- ' . $file,
                    'UPLOADED_DATE' => $download_date,
                    'PAPER_TYPE' => $request->paper_type,
                    'IP' => $localIP,
                    'SYS_NAME' => $clientIP,
                    'ACTION' => 'Download',
                    'PAGE_NAME' => 'Examination',
                    'CREATED_AT' => Carbon::now(),
                ]);

                // ✅ Download file response
                return response()->download($tempFile, basename($fileUrl))->deleteFileAfterSend(true);
            } catch (\Exception $e) {
                // return back()->withErrors(['otp' => 'Error downloading file: ' . $e->getMessage()]);
                return back()->withErrors(['otp' => 'Error downloading file: or File not found! ']);
            }
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    // =====================================tp to start===================

    //======================================= pc get =================




    public function fpsave(Request $request)
    {

        session(['fingerprint' => $request->input('fingerprint')]);

        $empExist = UacControl::where('emp_id', Auth::user()->emp_id)
            ->where('u_count', 0)
            ->get();

        if (!$empExist->isEmpty()) {
            // Record mila — update karo
            UacControl::where('emp_id', Auth::user()->emp_id)
                ->where('u_count', 0)
                ->update([
                    'ip_address' => $request->input('fingerprint'),
                    'u_count' => 1,
                    'start_date' => Carbon::now(),
                    'status' => 1,
                ]);

            session(['fingerprint' => $request->input('fingerprint')]);

            return response()->json(['status' => true, 'fingerprint' => 'dsdasdone']);
        } else {
            // Record nahi mila — insert karo


            return response()->json(['status' => false, 'fingerprint' => '']);
        }



        // You can save fingerprint in DB or session as needed
    }
}
