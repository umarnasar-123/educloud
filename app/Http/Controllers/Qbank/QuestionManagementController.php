<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class QuestionManagementController extends Controller
{
    public function index(Request $request)
    {

        $emp_id = Auth::user()->emp_id;
        $sirSamiId = Auth::user()->emp_id;


        if (isset($request->status) && $request->status == 'New') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                // ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.ID', '=', 'qb_questions.SUB_SUBJECT_ID')

                ->where('qb_questions.status', '=', 'New')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                ->where('user_id', '=', $emp_id)
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title', 'qb_sub_subjects.subject_id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
                ->orderBy('qb_questions.id', 'asc')
                ->get();
        } else if (isset($request->status) && $request->status == 'Rejected') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                // ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.ID', '=', 'qb_questions.SUB_SUBJECT_ID')

                ->where('qb_questions.status', '=', 'Rejected')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                ->where('user_id', '=', $emp_id)
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title', 'qb_sub_subjects.subject_id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
                ->orderBy('qb_questions.id', 'asc')
                ->get();
        } else if (isset($request->status) && $request->status == 'Approved') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                // ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')

                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.ID', '=', 'qb_questions.SUB_SUBJECT_ID')

                ->where('qb_questions.status', '=', 'Approved')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                ->where('user_id', '=', $emp_id)
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title', 'qb_sub_subjects.subject_id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
                ->orderBy('qb_questions.id', 'asc')
                ->get();
        } else if($sirSamiId =='1005152'){
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                // ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.ID', '=', 'qb_questions.SUB_SUBJECT_ID')
//                ->where('user_id', '=', $emp_id)
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title', 'qb_sub_subjects.subject_id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')

                ->orderBy('qb_questions.id', 'asc')

                ->get();
        }
            else {

            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                // ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.ID', '=', 'qb_questions.SUB_SUBJECT_ID')
                ->where('user_id', '=', $emp_id)
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title', 'qb_sub_subjects.subject_id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')

                ->orderBy('qb_questions.id', 'asc')

                ->get();
        }


        //        dd($data);
        return view('qbank.questions.questions_list', ['data' => $data]);
    }

    public function create()
    {
        //dd($programs);
        $emp_id =auth()->user()->emp_id ?? '';
        // $emp_id =10171;
        $program_ids =DB::table('active_offerings')->where('emp_id', $emp_id)->pluck('program_id');
        $program_ids = $program_ids->toArray(); // Convert the collection to an array
        // dd( $program_ids);
        $programs = DB::table('programs')->whereIn('program_id', $program_ids)->get();
        // $programs = DB::table('programs')->get();
        $programs = DB::table('programs')->get();
        // $programs = DB::table('ALL_OFFERINGS')->get()->pluck('offer_id');
        // $programs = DB::select('ALL_OFFERINGS')->get()->pluck('offer_id');
        // $programs = DB::table('ALL_OFFERINGS')->pluck('offer_id')->toArray();
        // $programs = DB::select('select offer_no from ALL_OFFERINGS where offer_no = :offer_no', ['offer_no' => 330]);
        // echo '<pre> ';
        // var_dump($programs);
        //dd($programs);
        // die;


        return view('qbank.questions.create_question', ['programs' => $programs]);
    }

    public function store(Request $request)
    {
                //dd($request);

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
            'id' => DB::raw('your_sequence_name.NEXTVAL'),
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
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now()
        );

        $data =   DB::table('qb_questions')->insertGetId($values);

        $module = DB::table('qb_modules')->where('id', '=', $request->module_id)->first();


        $ques_code = $subject_short_name . $module->year . $module->module_short_name . $currentYear . $data;

        //Add Question Code
        $update_question_status = DB::table('qb_questions')
            ->where('id', $data)
            ->update(['question_code' => $ques_code]);


        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status =  1  : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1  : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1  : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1  : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1  : $opt5_status = 0;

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

    public function edit($id)
    {
        $programs = DB::table('programs')->get();
        $data = DB::table('qb_questions')
            ->leftJoin('qb_answers', 'qb_answers.q_id', '=', 'qb_questions.id')
            ->where('qb_questions.id', '=', $id)
            ->select('qb_questions.*', 'qb_answers.id as ans_id', 'qb_answers.q_id', 'qb_answers.opt1', 'qb_answers.opt1_status', 'qb_answers.opt2', 'qb_answers.opt2_status', 'qb_answers.opt3', 'qb_answers.opt3_status', 'qb_answers.opt4', 'qb_answers.opt4_status', 'qb_answers.opt5', 'qb_answers.opt5_status')
            ->first();
        //        dd($data);
        return view('qbank.questions.edit_question', ['programs' => $programs, 'data' => $data]);
    }

    public function update(Request $request, $id)
    {

        //        $question_code = 'asda';

        $values = array(
            //            "program_id" => $request->program_id,
            //            "module_id" =>$request->module_id,
            //            "subject_id" =>$request->subject_id,
            //            "question_code" =>$question_code,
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

        $data =   DB::table('qb_questions')
            ->limit(1)
            ->where('id', '=', $id)
            ->update($values);


        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status =  1  : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1  : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1  : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1  : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1  : $opt5_status = 0;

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

    public function importQuestions()
    {
        $programs = DB::table('programs')->get();

        return view('qbank.questions.import_question', ['programs' => $programs]);
    }

    public function importQuestionsPost(Request $request)
    {
        //        dd($request);
        $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

        $sub_course_id = isset($request->sub_course_id) && $request->sub_course_id ? $request->sub_course_id : '';


        $file = $request->file('file');
        if ($file) {
            $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
            $data = Excel::toArray([], $filePath);
            //            dd($data);

            for ($i = 1; $i < count($data[0]); $i++) {
                //                dd(trim($data[0][$i][1]));
                $values = array(
                    'question_code' => '',
                    'question' => trim($data[0][$i][1]),
                    'book_reference' => $data[0][$i][2],
                    'coginitive_level' => $data[0][$i][3],
                    'user_id' => Auth::user()->emp_id,
                    'program_id' => $request->program_id,
                    'module_id' => $request->module_id,
                    'subject_id' => in_array($request->program_id, $arrayOfEngineeringProgramIds) ? 0000000 : $request->subject_id,
                    'sub_subject_id' => $sub_course_id,
                    'importance' => $data[0][$i][10],
                    'difficulty_index' => $data[0][$i][11],
                    'topic_name' => $data[0][$i][12],
                    'sub_topic_name' => $data[0][$i][13],
                    'status' => 'Approved',
                    'duplication_status' =>  'unique',
                    'created_at' =>  Carbon::now(),
                    'updated_at' =>  Carbon::now(),
                    'q_clo_column' => in_array($request->program_id, $arrayOfEngineeringProgramIds) ? $request->subject_id : null,

                );

                $lastId =  DB::table('qb_questions')->insertGetId($values);


                $currentYear = date("y");
                $subject_name = in_array($request->program_id, $arrayOfEngineeringProgramIds) ? strtoupper($request->subject_id) : DB::table('courses')->where('course_id', '=', $request->subject_id)->first();

                $input = in_array($request->program_id, $arrayOfEngineeringProgramIds)  ? 'clo'.strtolower($request->subject_id) : $subject_name->course_code;
                $parts = explode("-", $input);

                if (count($parts) > 0) {
                    $subject_short_name = $parts[0];
                } else {
                    $subject_short_name = "";
                }
                $module = DB::table('qb_modules')->where('id', '=', $request->module_id)->first();


                $ques_code = $subject_short_name . $module->year . $module->module_short_name . $currentYear . $lastId;

                //Add Question Code
                $update_question_status = DB::table('qb_questions')
                    ->where('id', $lastId)
                    ->update(['question_code' => $ques_code]);


                $answerKey = trim($data[0][$i][9]);
                $answerKey === 'A' ? $answerAStatus = 1 : $answerAStatus = 0;
                $answerKey === 'B' ? $answerBStatus = 1 : $answerBStatus = 0;
                $answerKey === 'C' ? $answerCStatus = 1 : $answerCStatus = 0;
                $answerKey === 'D' ? $answerDStatus = 1 : $answerDStatus = 0;
                $answerKey === 'E' ? $answerEStatus = 1 : $answerEStatus = 0;

                $answers = array(
                    'q_id' => $lastId,
                    'opt1' => $data[0][$i][4],
                    'opt1_status' => $answerAStatus,
                    'opt2' => $data[0][$i][5],
                    'opt2_status' => $answerBStatus,
                    'opt3' => $data[0][$i][6],
                    'opt3_status' => $answerCStatus,
                    'opt4' => $data[0][$i][7],
                    'opt4_status' => $answerDStatus,
                    'opt5' => $data[0][$i][8],
                    'opt5_status' => $answerEStatus,
                );
                $answersSave = DB::table('qb_answers')->insertGetId($answers);
            }
        }
        return redirect()->route('questions-index')->with('success', 'Question Created Successfully');
    }
    public function getModules(Request $request)
    {
            //    dd($request);
        $modules = DB::table('qb_modules')->where('program_id', '=', $request->program_id)->get();
        return response()->json($modules);
    }


    public function reviewQuestions(Request $request)
    {

        if (isset($request->status) && $request->status == 'New') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                ->where('qb_questions.status', '=', 'New')
                //            ->where('approval', '=', 'pending')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
                ->orderByDesc('qb_questions.id')
                ->get();
        } else if (isset($request->status) && $request->status == 'Rejected') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                ->where('qb_questions.status', '=', 'Rejected')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')

                //            ->where('approval', '=', 'pending')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
                ->orderByDesc('qb_questions.id')
                ->get();
        } else if (isset($request->status) && $request->status == 'Approved') {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                ->where('qb_questions.status', '=', 'Approved')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')

                //            ->where('approval', '=', 'pending')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
                ->orderByDesc('qb_questions.id')
                ->get();
        } else {
            $data = DB::table('qb_questions')
                ->leftJoin('programs', 'programs.program_id', '=', 'qb_questions.program_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                ->leftJoin('qb_subjects', 'qb_subjects.id', '=', 'qb_questions.subject_id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                //            ->where('approval', '=', 'pending')
                //            ->where('user_id', $user_id)
                ->select('qb_questions.*', 'programs.program_short_name', 'qb_modules.module_name', 'courses.course_title')
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                ->orderByDesc('qb_questions.id')
                ->get();
        }


        //        dd($data);
        return view('qbank.questions.questions_review', ['data' => $data]);
    }

    public function reviewEdit(Request $request, $id)
    {
        $programs = DB::table('programs')->get();
        $data = DB::table('qb_questions')
            ->leftJoin('qb_answers', 'qb_answers.q_id', '=', 'qb_questions.id')
            ->where('qb_questions.id', '=', $id)
            ->select('qb_questions.*', 'qb_answers.id as ans_id', 'qb_answers.q_id', 'qb_answers.opt1', 'qb_answers.opt1_status', 'qb_answers.opt2', 'qb_answers.opt2_status', 'qb_answers.opt3', 'qb_answers.opt3_status', 'qb_answers.opt4', 'qb_answers.opt4_status', 'qb_answers.opt5', 'qb_answers.opt5_status')
            ->first();
        //        dd($data);
        return view('qbank.questions.question_review_edit', ['programs' => $programs, 'data' => $data]);
    }
    public function reviewUpdate(Request $request, $id)
    {
        //        dd($id, $request);
        $emp_id = Auth::user()->emp_id;
        $values = array(
            'status' => $request->status,
            'updated_by' => $emp_id,
            'q_note' => $request->q_note,
            'updated_at' => Carbon::now()
        );

        DB::table('qb_questions')
            ->limit(1)
            ->where('id', '=', $id)
            ->update($values);

        return redirect()->route('review-questions')->with('success', 'Question Updated Successfully');
    }


    public function getSubjects(Request $request)
    {

        $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
                    //    ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=','qb_subjects.course_id')
            ->where('qb_subjects.module_id', '=', $request->module_id)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title')
            ->orderBy('id', 'Asc')
            ->get();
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


            // dd($subjects);
        return response()->json($subjects);
    }
    public function getSubject(Request $request)
    {

        $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.id', '=', 'qb_subjects.sub_course_id')
            ->where('qb_subjects.module_id', '=', $request->module_id)
            ->select('qb_subjects.*', 'courses.course_id as cour_id', 'courses.course_title', 'qb_sub_subjects.id as sub_sub_id', 'qb_sub_subjects.sub_subject_name')
            ->distinct()
            ->get();
        //            dd($subjects);
        return response()->json($subjects);
    }

    public function delete($id)
    {
        //        dd($id);

        $question = DB::table('QB_QUESTIONS')
            ->where('id', $id)
            ->delete();

        $answers = DB::table('QB_ANSWERS')
            ->where('Q_ID', $id)
            ->delete();

        return redirect()->route('questions-index')->with('success', 'Question Deleted Successfully');
    }

    // ==================== Q-bank duplication start work SA display faculties ====================

    function getFaculty()  {
        $getFaculty = DB::table('qb_questions')
            ->select('employees.EMP_NAME', 'employees.EMP_ID')
            ->leftJoin('employees', 'qb_questions.USER_ID', '=', 'employees.EMP_ID')
            ->groupBy('employees.EMP_NAME', 'employees.EMP_ID')
            ->get();

        // echo '<pre>';
        // var_dump($getFaculty);
        // die;

        return view('qbank.question-duplication.faculty-list', ['getFaculty' => $getFaculty]);

    }
    function questionListEmployeeById($id){

        $empId=base64_decode($id) ?? 0 ;
        // $empId=$id ?? 0 ;
        // $empId=1005001;

        $getQuestionByEmployeeId = DB::table('qb_questions')
            ->select(
                'employees.EMP_ID as empid',
                'employees.EMP_NAME as empname',
                'qb_questions.*',
                'programs.PROGRAM_ID as programid',
                'programs.PROGRAM_NAME as programname',
                'qb_answers.Q_ID as QuestionID',
                'qb_answers.OPT1 as answeroption1',
                'qb_answers.OPT2 as answeroption2',
                'qb_answers.OPT3 as answeroption3',
                'qb_answers.OPT4 as answeroption4',
                'qb_answers.OPT5 as answeroption5',
                'qb_answers.OPT1_STATUS as optionstatus1',
                'qb_answers.OPT2_STATUS as optionstatus2',
                'qb_answers.OPT3_STATUS as optionstatus3',
                'qb_answers.OPT4_STATUS as optionstatus4',
                'qb_answers.OPT5_STATUS as optionstatus5',
                'qb_modules.id as module_id',
                'qb_modules.MODULE_NAME'
            )
            ->leftJoin('employees', 'qb_questions.USER_ID', '=', 'employees.EMP_ID')
            ->leftJoin('programs', 'qb_questions.program_id', '=', 'programs.PROGRAM_ID')
            ->leftJoin('qb_answers', 'qb_questions.ID', '=', 'qb_answers.Q_ID')
            ->leftJoin('qb_modules', 'qb_questions.module_id', '=', 'qb_modules.ID')
            ->where('qb_questions.USER_ID', $empId)
            ->where('qb_questions.DUPLICATION_STATUS', 'duplicate')
            ->orderBy('qb_questions.CREATED_AT', 'desc') // Assuming CREATED_AT is in qb_questions table
            // ->limit(100)
            ->get();



        $getQuestionByEmployeeId  = $getQuestionByEmployeeId ?? [];
        // dd($getQuestionByEmployeeId);

        // var_dump($getQuestionByEmployeeId->id);
        // die;
        return view('qbank.question-duplication.question-list-employee-by-id', ['getQuestionByEmployeeId' => $getQuestionByEmployeeId]);

    }

    function questionDuplicationUpdateStatus(Request $request)  {
        $questionId = $request->input('question_id');
        $status = $request->input('status');

        // Update the status in your database
        $question = DB::table('qb_questions')->where('id', $questionId)->first();
        // dd($question);
        if ($question) {
            switch ($status) {
                case 'duplicate':
                    DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status]);
                    break;
                case 'unique':
                    DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status, 'PERCENTAGE_SIMILARITY' => null, 'status' => 'Approved' ]);
                    break;
                case 'archive':
                    DB::table('qb_questions')->where('id', $questionId)->update(['duplication_status' => $status]);
                    break;
            }


            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            // If the question with $questionId does not exist
            return response()->json(['success' => false, 'message' => 'Question not found'], 404);
        }
    }

    // =================== this function of seaching all dulpicate question ===================
    function dulicationAndUniqueUpdate() {
        // DB::table('qb_questions')->where('id', 10686)->update(['status' => 'Approved']);
        // DB::table('qb_questions')->where('id', 10691)->update(['status' => 'Approved']);
        // DB::table('qb_questions')->where('id', 10686)->update(['status' => 'New']);
        // DB::table('qb_questions')->where('id', 10691)->update(['status' => 'New']);

        // DB::table('qb_questions')->whereIn('id', [9029, 9027, 9026, 9028])->update(['status' => 'Approved']);
        // DB::table('qb_questions')->whereIn('id', [9029, 9027, 9026, 9028])->update(['status' => 'New']);

        // return 'done';
        // die;
        $batchSize = 60; // Further reduce the batch size
        $offset = 0;

        $similarGroups = []; // To keep track of groups of similar questions
        $allQuestions = []; // To keep track of all questions across batches

        do {
            $limit = $batchSize + $offset;
            $programs = DB::select('
                SELECT id, question FROM (
                    SELECT id, question, ROWNUM rnum
                    FROM (
                        SELECT id, question
                        FROM qb_questions
                        ORDER BY question
                    )
                    WHERE ROWNUM <= ?
                )
                WHERE rnum > ?', [$limit, $offset]);

            if (empty($programs)) {
                break; // Exit loop if no more records are fetched
            }

            $questions = [];
            foreach ($programs as $program) {
                $questions[] = ['id' => $program->id, 'question' => $program->question];
            }

            $startIndex = count($allQuestions); // Starting index for the current batch in the global array
            $allQuestions = array_merge($allQuestions, $questions); // Append current batch to global array

            // Compare questions within the current batch
            for ($i = 0; $i < count($questions); $i++) {
                for ($j = $i + 1; $j < count($questions); $j++) {
                    $similarity = $this->similarity_percentage($questions[$i]['question'], $questions[$j]['question']);
                    if ($similarity >= 90) {
                        $globalI = $startIndex + $i; // Adjust index to global array
                        $globalJ = $startIndex + $j; // Adjust index to global array

                        $foundInGroup = false;
                        foreach ($similarGroups as &$group) {
                            if (in_array($globalI, $group['indices']) || in_array($globalJ, $group['indices'])) {
                                $group['indices'][] = $globalI;
                                $group['indices'][] = $globalJ;
                                $group['indices'] = array_unique($group['indices']);
                                $group['similarities'][] = $similarity;
                                $foundInGroup = true;
                                break;
                            }
                        }
                        if (!$foundInGroup) {
                            $similarGroups[] = [
                                'indices' => [$globalI, $globalJ],
                                'similarities' => [$similarity]
                            ];
                        }
                    }
                }
            }

            $offset += $batchSize; // Move to the next batch

        } while (true);

        // Mark duplicates and unique questions
        $duplicateIds = [];
        $percentageMap = [];
        foreach ($similarGroups as $group) {
            foreach ($group['indices'] as $index) {
                $duplicateIds[] = $allQuestions[$index]['id'];
            }
            $averageSimilarity = array_sum($group['similarities']) / count($group['similarities']);
            foreach ($group['indices'] as $index) {
                $percentageMap[$allQuestions[$index]['id']] = $averageSimilarity;
            }
        }
        $duplicateIds = array_unique($duplicateIds);

        // Debugging
        echo '<pre>';
        print_r($duplicateIds[0]);
        // print_r($percentageMap[0]);
        echo '</pre>';
        // die;
        // Check if duplicateIds is not empty
        if (empty($duplicateIds)) {
            echo "No duplicates found.";
            die;
        }

        // Update the status in the database
        try {
            DB::beginTransaction();

            if (!empty($duplicateIds)) {
                foreach ($duplicateIds as $id) {
                    $percentage = $percentageMap[$id];
                    DB::table('qb_questions')->where('id', $id)->update(['DUPLICATION_STATUS' => 'duplicate', 'PERCENTAGE_SIMILARITY' => $percentage]);
                }
            }

            DB::table('qb_questions')->whereNotIn('id', $duplicateIds)->update(['DUPLICATION_STATUS' => 'unique']);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Error: ' . $e->getMessage();
            die;
        }
        return 'done';
    }

    // =================== this function of seaching new status dulpicate question using scan button ===================
    function dulicationAndUniqueScanQuestion() {
        $batchSize = 60; // Batch size for fetching records
        $offset = 0;

        $similarGroups = []; // To keep track of groups of similar questions
        $allQuestions = []; // To keep track of all questions across batches

        // Fetch questions from qb_questions with status 'new'
        $newQuestions = DB::select('SELECT id, question FROM qb_questions WHERE status = ?', ['New']);
        // dd( $newQuestions);
        if (empty($newQuestions)) {
            return redirect()->back()->with('error', "No duplication questions found.");
        }

        // Convert newQuestions to an associative array
        $newQuestionsArray = [];
        foreach ($newQuestions as $newQuestion) {
            $newQuestionsArray[] = ['id' => $newQuestion->id, 'question' => $newQuestion->question];
        }

        do {
            $limit = $batchSize + $offset;

            // Fetch records from qb_questions with DUPLICATION_STATUS as 'unique'
            $programs = DB::select('
                SELECT id, question FROM (
                    SELECT id, question, ROWNUM rnum
                    FROM (
                        SELECT id, question
                        FROM qb_questions
                        WHERE DUPLICATION_STATUS = \'unique\'
                        ORDER BY question
                    )
                    WHERE ROWNUM <= :limit
                )
                WHERE rnum > :offset', ['limit' => $limit, 'offset' => $offset]);

            if (empty($programs)) {
                break; // Exit loop if no more records are fetched
            }

            $questions = [];
            foreach ($programs as $program) {
                $questions[] = ['id' => $program->id, 'question' => $program->question];
            }

            // Compare each unique question with all new questions to find maximum similarity
            foreach ($questions as $q1) {
                $maxSimilarity = 0;

                foreach ($newQuestionsArray as $q2) {
                    $similarity = $this->similarity_percentage($q1['question'], $q2['question']);
                    if ($similarity > $maxSimilarity) {
                        $maxSimilarity = $similarity;
                    }
                }

                // Mark as 'duplicate' if maximum similarity is 90% or more, otherwise mark as 'unique'
                if ($maxSimilarity >= 90) {
                    DB::table('qb_questions')->where('id', $q1['id'])->where('status', 'New')->update(['DUPLICATION_STATUS' => 'duplicate', 'PERCENTAGE_SIMILARITY' => $maxSimilarity]);
                } else {
                    DB::table('qb_questions')->where('id', $q1['id'])->where('status', 'New')->update(['DUPLICATION_STATUS' => 'unique']);
                }
            }

            $offset += $batchSize; // Move to the next batch

        } while (true);

        // Redirect back with success message
        return redirect()->back()->with('success', "Duplication Questions Scanning completed. You can now check the list below.");
    }

    private function similarity_percentage($str1, $str2)
    {
        $string1 = substr($str1, 0, 255); // Truncate $string1 to a maximum length of 255 characters
        $string2 = substr($str2, 0, 255); // Truncate $string2 to a maximum length of 255 characters

        $levenshtein = levenshtein($string1, $string2); // Calculate Levenshtein distance

        $maxLength = max(strlen($string1), strlen($string2));
        return (1 - $levenshtein / $maxLength) * 100;
    }

    function questionMultipleArchive(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            try {
                DB::beginTransaction();
                DB::table('qb_questions')
                    ->whereIn('id', $ids)
                    ->update(['status' => 'Archive']);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'An error occurred while archiving the questions.'], 500);
            }
        }
        return response()->json(['success' => true]);
    }
    function duplicateQuestionmultipleArchive(Request $request)
    {
        $ids = $request->input('ids');
        // dd($ids);
        if (!empty($ids)) {
            try {
                DB::beginTransaction();
                DB::table('qb_questions')
                    ->whereIn('id', $ids)
                    ->update(['DUPLICATION_STATUS' => 'archive']);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'An error occurred while archiving the questions.'], 500);
            }
        }
        return response()->json(['success' => true]);
    }

        // =============== upload teacher question  =================

    function qbank_offerno_list() {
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

        $offer_no_get=DB::table('active_offerings')
        ->select('active_offerings.*',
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
        // dd($offer_no_get);
        return view('qbank.questions.teacher-with-offerno-list', ['offer_no_get' => $offer_no_get]);
    }

    function qbank_offerno_list_create($offer_no){
        $emp_id =auth()->user()->emp_id ?? '';
        // $emp_id =10171;
        $offer_no  = base64_decode($offer_no);
        // dd($offer_no);
        $program_ids =DB::table('active_offerings')->where(['emp_id' => $emp_id, 'offer_no' =>$offer_no ])->pluck('program_id');
        $program_ids = $program_ids->toArray(); // Convert the collection to an array

        // dd( $program_ids);
        $programs = DB::table('programs')->whereIn('program_id', $program_ids)->get();
        // dd( $programs);
        // dd($offer_no);
        return view('qbank.questions.teacher-with-offerno-question-create', ['programs' => $programs, 'offer_no' =>$offer_no ]);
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

        $data =   DB::table('qb_questions')->insertGetId($values);

        $module = DB::table('qb_modules')->where('id', '=', $request->module_id)->first();


        $ques_code = $subject_short_name . $module->year . $module->module_short_name . $currentYear . $data;

        //Add Question Code
        $update_question_status = DB::table('qb_questions')
            ->where('id', $data)
            ->update(['question_code' => $ques_code]);


        isset($request->opt_status) && $request->opt_status == 1 ? $opt1_status =  1  : $opt1_status = 0;
        isset($request->opt_status) && $request->opt_status == 2 ? $opt2_status = 1  : $opt2_status = 0;
        isset($request->opt_status) && $request->opt_status == 3 ? $opt3_status = 1  : $opt3_status = 0;
        isset($request->opt_status) && $request->opt_status == 4 ? $opt4_status = 1  : $opt4_status = 0;
        isset($request->opt_status) && $request->opt_status == 5 ? $opt5_status = 1  : $opt5_status = 0;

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

        $emp_id =auth()->user()->emp_id ?? '';
        $subjects = DB::table('qb_subjects')
            ->select('qb_subjects.*',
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


            // dd($subjects);
        return response()->json($subjects);
    }
}
