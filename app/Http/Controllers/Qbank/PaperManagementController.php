<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\QBankLogTrait;
use Illuminate\Support\Facades\Storage;

class PaperManagementController extends Controller
{
    use QBankLogTrait;
    public function index()
    {
        $papers = DB::table('qb_papers')
            ->leftJoin('programs', 'programs.program_id', '=', 'qb_papers.program_id')
            ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_papers.module_id')
            ->select('qb_papers.*', 'programs.program_short_name', 'qb_modules.module_name')
            ->orderBy('qb_papers.id', 'desc')
            ->get();
        //        dd($papers);
        return view('qbank.papers.papers_list', ['papers' => $papers]);
    }

    public function create()
    {
        $programs = DB::table('programs')->get();

        return view('qbank.papers.create_paper', ['programs' => $programs]);
    }

    // =========================== new code SA =============================

    // public function store(Request $request)
    // {
    //     // dd( $request->all());
    //     $subjects = DB::table('qb_subjects')
    //     ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
    //     ->where('module_id', '=', $request->module_id)->orderBy('id', 'Asc')->get();
    //     // dd( $subjects);
    //     // dd( $subjects->sum('ques_qty'));

    //     $paper_questions = array();
    //     $added_questions = collect(); // To track added questions
    //     $iteration=0;
    //     foreach ($subjects as $subject) {

    //         // New Questions (70%)
    //         $new_questions_count = ceil($subject->ques_qty * 0.7);
    //         $new_questions = DB::table('qb_questions')
    //             ->where('subject_id', '=', $subject->course_id)
    //             ->where('sub_subject_id', '=', $subject->sub_course_id)
    //             ->where('module_id', '=', $request->module_id)
    //             ->where('status', '=', 'Approved')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             ->whereYear('created_at', '=', date('Y'))
    //             ->orderByRaw('DBMS_RANDOM.VALUE()')
    //             ->limit($new_questions_count)
    //             ->distinct()
    //             ->pluck('id');

    //         // Old Questions (30%)
    //         $old_questions_count = $subject->ques_qty - $new_questions_count;




    //         $old_questions = DB::table('qb_questions')
    //             ->where('subject_id', '=', $subject->course_id)
    //             ->where('sub_subject_id', '=', $subject->sub_course_id)
    //             ->where('module_id', '=', $request->module_id)
    //             ->where('status', '=', 'Approved')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             ->whereYear('created_at', '<', date('Y'))
    //             ->orderByRaw('DBMS_RANDOM.VALUE()')
    //             ->limit(0)
    //             ->distinct()
    //             ->pluck('id');


    //             // Check if total questions are less than required, fill with remaining questions
    //         $remaining_questions_count = $subject->ques_qty - $new_questions->count() ?? 0 -  0;
    //         if ($remaining_questions_count > 0) {
    //             $remaining_questions = DB::table('qb_questions')
    //                 ->where('subject_id', '=', $subject->course_id)
    //                 ->where('sub_subject_id', '=', $subject->sub_course_id)
    //                 ->where('module_id', '=', $request->module_id)
    //                 ->where('status', '=', 'Approved')
    //                 ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //                 ->orderByRaw('DBMS_RANDOM.VALUE()')
    //                 ->limit($remaining_questions_count)
    //                 ->distinct()
    //                 ->pluck('id');


    //             $questions = $new_questions->merge($old_questions)->merge($remaining_questions);

    //         } else {
    //             $questions = $new_questions->merge($old_questions);
    //         }

    //         // Add questions to paper_questions if not already added
    //         // if ($iteration == 2) { // Check if it's the second iteration
    //         //     dd($old_questions_count,'old_questions_count ', $new_questions,'new_questions ', $new_questions_count,'new_questions_count ', $questions,'questions'); // Dump the value
    //         //     // dd($questions, 'questions', $new_questions, 'new_questions', $old_questions, 'old_questions', $remaining_questions ?? [], 'remaining_questions');
    //         // }

    //         // $iteration++; // Increment the iteration counter

    //         // if ($iteration == 9) { // Check if it's the second iteration
    //         //     dd($questions,  'questions '); // Dump the value
    //         // }



    //         foreach ($questions as $question) {
    //             if (!$added_questions->contains($question)) {
    //                 array_push($paper_questions, $question);
    //                 $added_questions->push($question); // Mark question as added
    //             }
    //         }
    //     }


    //     dd(count($paper_questions), 'count');

    //     $paper = array(
    //         'program_id' => $request->program_id,
    //         'module_id' => $request->module_id,
    //         'created_at' => Carbon::now(),
    //         'updated_at' => Carbon::now(),
    //     );


    //     dd($paper_questions );
    //     $paper_id = DB::table('qb_papers')->insertGetId($paper);

    //     foreach ($paper_questions as $paper_question) {
    //         $paper_detail = array(
    //             'paper_id' => $paper_id,
    //             'question_id' => $paper_question,
    //             'created_at' => Carbon::now(),
    //             'updated_at' => Carbon::now(),
    //         );
    //         DB::table('qb_paper_details')->insert($paper_detail);
    //     }

    //     return redirect()->route('paper-index')->with('success', 'Paper Created Successfully');
    // }

    public function store(Request $request)
    {
        $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];



        if(in_array($request->program_id, $arrayOfEngineeringProgramIds)){
            $subjects = DB::table('qb_subjects')
            ->where('module_id', '=', $request->module_id)
            ->orderBy('id', 'asc')
            ->get();
        }else{
            $subjects = DB::table('qb_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_subjects.course_id')
            ->where('module_id', '=', $request->module_id)
            ->orderBy('id', 'asc')
            ->get();
        }


        // dd($subjects);
            $iteration=0;

            // dd( $subjects[0]);
        $paper_questions = [];
        $added_questions = collect(); // To track added questions
        // =========================== B.S program == 7 =============//
        if($request->program_id==7){

            foreach ($subjects as $subject) {
                $iteration++; // Increment the iteration counter
                // New Questions (70%)
                $new_questions_count = ceil($subject->ques_qty * 0.7);
                $new_questions = collect(); // Initialize as empty collection
                if ($new_questions_count > 0) {
                    $new_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', 0000000)
                        ->where('module_id', '=', $request->module_id)
                        ->where('program_id', '=', 7)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereYear('created_at', '=', date('Y'))
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($new_questions_count)
                        ->distinct()
                        ->pluck('id');
                }

                // Old Questions (30%)
                $old_questions_count = $subject->ques_qty - $new_questions->count();
                $old_questions = collect(); // Initialize as empty collection
                if ($old_questions_count > 0) {
                    $old_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', 0000000)
                        ->where('program_id', '=', 7)
                        ->where('module_id', '=', $request->module_id)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereYear('created_at', '<>', date('Y'))
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($old_questions_count)
                        ->distinct()
                        ->pluck('id');
                }

                // Check if total questions are less than required, fill with remaining questions
                $all_questions = $new_questions->merge($old_questions)->unique();
                $all_question_ids = $all_questions->toArray();


                $remaining_questions_count = $subject->ques_qty - $new_questions->count() - $old_questions->count();

                $remaining_questions = collect(); // Initialize as empty collection
                if ($remaining_questions_count > 0) {
                    $remaining_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', 0000000)
                        ->where('program_id', '=', 7)
                        ->where('module_id', '=', $request->module_id)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereNotIn('id', $all_question_ids)
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($remaining_questions_count)
                        // ->distinct()
                        ->pluck('id');


                }


                $all_questions_new = $all_questions->merge($remaining_questions)->unique();

                $questions = $all_questions_new;

                // Add questions to paper_questions if not already added
                foreach ($questions as $question) {
                    if (!$added_questions->contains($question)) {
                        $paper_questions[] = $question;
                        $added_questions->push($question); // Mark question as added
                    }
                }
            }


        }else{
            foreach ($subjects as $subject) {
                $iteration++; // Increment the iteration counter
                // New Questions (70%)
                $new_questions_count = ceil($subject->ques_qty * 0.7);
                $new_questions = collect(); // Initialize as empty collection
                if ($new_questions_count > 0) {
                    $new_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', $subject->course_id)
                        ->where('sub_subject_id', '=', $subject->sub_course_id)
                        ->where('module_id', '=', $request->module_id)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereYear('created_at', '=', date('Y'))
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($new_questions_count)
                        ->distinct()
                        ->pluck('id');
                }

                // Old Questions (30%)
                $old_questions_count = $subject->ques_qty - $new_questions->count();
                $old_questions = collect(); // Initialize as empty collection
                if ($old_questions_count > 0) {
                    $old_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', $subject->course_id)
                        ->where('sub_subject_id', '=', $subject->sub_course_id)
                        ->where('module_id', '=', $request->module_id)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereYear('created_at', '<>', date('Y'))
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($old_questions_count)
                        ->distinct()
                        ->pluck('id');
                }

                // Check if total questions are less than required, fill with remaining questions
                $all_questions = $new_questions->merge($old_questions)->unique();
                $all_question_ids = $all_questions->toArray();


                $remaining_questions_count = $subject->ques_qty - $new_questions->count() - $old_questions->count();

                $remaining_questions = collect(); // Initialize as empty collection
                if ($remaining_questions_count > 0) {
                    $remaining_questions = DB::table('qb_questions')
                        ->where('subject_id', '=', $subject->course_id)
                        ->where('module_id', '=', $request->module_id)
                        ->where('status', '=', 'Approved')
                        ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                        ->whereNotIn('id', $all_question_ids)
                        ->orderByRaw('DBMS_RANDOM.VALUE()')
                        ->limit($remaining_questions_count)
                        // ->distinct()
                        ->pluck('id');


                }


                $all_questions_new = $all_questions->merge($remaining_questions)->unique();

                $questions = $all_questions_new;

                // Add questions to paper_questions if not already added
                foreach ($questions as $question) {
                    if (!$added_questions->contains($question)) {
                        $paper_questions[] = $question;
                        $added_questions->push($question); // Mark question as added
                    }
                }
            }
        }



        // dd(count($paper_questions), 'count');
        $arrayOfEngineeringProgramIds = [7, 1, 187, 184, 188, 169, 189, 129, 121, 240, 94, 3, 245];

        $paper = [
            'program_id' => $request->program_id,
            'module_id' => $request->module_id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'paper_clo_column' => in_array($request->program_id, $arrayOfEngineeringProgramIds) ? 'CLO' : null
        ];

        $paper_id = DB::table('qb_papers')->insertGetId($paper);
         // $getallQuestions= DB::table('qb_questions')->whereIn('id',$paper_questions)->get(['id','question']);
         $emp_code =auth()->user()->emp_id;
         $getAllQuestions = DB::table('qb_questions')
         ->whereIn('id', $paper_questions)
         ->pluck('question') // Only get the 'question' column
         ->toArray();

         // dd($getallQuestions);
         $questionsString = implode(' || ', $getAllQuestions);
         $questionsIds = implode(' || ', $paper_questions);

         DB::table('papercreateinfosave')->insert([
             'paper_id' => $paper_id,
             'question_info' => $questionsString,
             'question_id' => $questionsIds, // Assuming you have a column named 'id_info' to store IDs
             'emp_id' => $emp_code,
             'paper_info' => json_encode($paper),
             'created_at' => Carbon::now(),
             'updated_at' => Carbon::now(),
         ]);

        foreach ($paper_questions as $paper_question) {
            $paper_detail = [
                'paper_id' => $paper_id,
                'question_id' => $paper_question,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            DB::table('qb_paper_details')->insert($paper_detail);
        }

        return redirect()->route('paper-index')->with('success', 'Paper Created Successfully');
    }
    // ======================== new code again SA ==========================



    // // ================================= old code ================================
    // public function store(Request $request)
    // {
    //     $subjects = DB::table('qb_subjects')->where('module_id', '=', $request->module_id)->orderBy('id', 'Asc')->get();
    //     $paper_questions = array();
    //     // dd($subjects);
    //     foreach ($subjects as $subject) {

    //         $sub_subjects = DB::table('qb_subjects')
    //             ->leftJoin('qb_sub_subjects', 'qb_subjects.course_id', '=', 'qb_sub_subjects.subject_id')
    //             ->where('qb_sub_subjects.subject_id', '=', $subject->course_id)
    //             //                ->distinct()
    //             ->get();

    //         $questions = DB::table('qb_questions')
    //             ->where('subject_id', '=', $subject->course_id)
    //             ->where('sub_subject_id', '=', $subject->sub_course_id)
    //             ->where('module_id', '=', $request->module_id)
    //             ->where('status', '=', 'Approved')
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')
    //             ->orderByRaw('DBMS_RANDOM.VALUE()')
    //             ->limit($subject->ques_qty)
    //             ->distinct()
    //             ->pluck('id');

    //         foreach ($questions as $question) {
    //             array_push($paper_questions, $question);
    //         }
    //     }
    //     // dd(count($paper_questions));
    //     $paper = array(
    //         'program_id' => $request->program_id,
    //         'module_id' => $request->module_id,
    //         'created_at' => Carbon::now(),
    //         'updated_at' => Carbon::now(),
    //     );
    //     $paper_id = DB::table('qb_papers')->insertGetId($paper);
    //     foreach ($paper_questions as $paper_question) {
    //         $paper_detail = array(
    //             'paper_id' => $paper_id,
    //             'question_id' => $paper_question,
    //             'created_at' => Carbon::now(),
    //             'updated_at' => Carbon::now(),
    //         );
    //         DB::table('qb_paper_details')->insert($paper_detail);
    //     }

    //     return redirect()->route('paper-index')->with('success', 'Paper Created Successfully');
    // }


    // ========================= old alog =================
    // public function paperDownload(Request $request, $id)
    // {
    //     $emp_code =auth()->user()->emp_id;
    //     // dd($emp_code);
    // ========================= old alog =================


    //     $localIP= $_SERVER["REMOTE_ADDR"];
    //     // Get the client's IP address
    //     $clientIP = $request->ip();

    //     // Perform a reverse DNS lookup to get the hostname
    //     $clientIP = gethostbyaddr($clientIP);

    //     $download_date = date('y-M-d H:i:s');
    //     $paperinfo =DB::table('qb_papers')
    //     ->where('qb_papers.id', '=', $id)
    //     ->select(
    //         'qb_papers.*',
    //         'qb_modules.id as moduleId',
    //         'qb_modules.module_name as moduleName',
    //         'programs.program_id as programId',
    //         'programs.program_name as programName'
    //     )
    //     ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_papers.module_id')
    //     ->leftJoin('programs', 'programs.program_id', '=', 'qb_papers.program_id')
    //     ->first();
    //     //    dd($paperinfo);
    //         $paper_detail = [
    //             'emp_id' => $emp_code,
    //             'course_title' => isset($paperinfo) ? 'Module'.$paperinfo->modulename.' modlueId'.$paperinfo->moduleid.' Program'.$paperinfo->programname.' ProgramID'.$paperinfo->programid.' PaperId'.$paperinfo->id.' PaperCreatedDate'.$paperinfo->created_at : '',
    //             'uploaded_date' => $download_date,
    //             'page_name' => 'Qbank Download Paper',
    //             'paper_type' => 'objective',
    //             'ip' => $localIP,
    //             'sys_name' => $clientIP,
    //             'action' => 'Download'
    //         ];

    //         DB::table('online_paper_sub_log')->insert($paper_detail);
    //         // $this->logInsert(json_encode($paper_detail),'download');
    //     $paper = DB::table('qb_paper_details')->where('paper_id', '=', $id)->pluck('question_id');
    //     $paper_questions = [];
    //     foreach ($paper as $pap) {
    //         $questions = DB::table('qb_questions')
    //             ->leftJoin('qb_answers', 'qb_answers.q_id', '=', 'qb_questions.id')
    //             ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
    //             ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')

    //             ->where('qb_questions.id', '=', $pap)
    //             ->where('qb_questions.DUPLICATION_STATUS', 'unique')

    //             ->select('qb_questions.*', 'qb_modules.module_name','courses.course_title','qb_answers.id as ans_id', 'qb_answers.q_id', 'qb_answers.opt1', 'qb_answers.opt1_status', 'qb_answers.opt2', 'qb_answers.opt2_status', 'qb_answers.opt3', 'qb_answers.opt3_status', 'qb_answers.opt4', 'qb_answers.opt4_status', 'qb_answers.opt5', 'qb_answers.opt5_status')
    //             ->first();
    //         array_push($paper_questions, $questions);
    //     }

    //     // dd($paper_questions);


    //     // foreach ($paper_questions as $key => $pap_ques) {

    //     //     Storage::append('paper_' . $id . '.txt', '(' . ++$key . '): ' . $pap_ques->question .  ' [' . ++$key . ']' .  ' [' . $pap_ques->id . ']' . ' [' . $pap_ques->course_title . ']' . ' [' . $pap_ques->module_name . ']');

    //     //     Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt1));
    //     //     Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt2));
    //     //     Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt3));
    //     //     Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt4));
    //     //     Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt5));

    //     //     isset($pap_ques->opt1_status) && $pap_ques->opt1_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'A') : '';
    //     //     isset($pap_ques->opt2_status) && $pap_ques->opt2_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'B') : '';
    //     //     isset($pap_ques->opt3_status) && $pap_ques->opt3_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'C') : '';
    //     //     isset($pap_ques->opt4_status) && $pap_ques->opt4_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'D') : '';
    //     //     isset($pap_ques->opt5_status) && $pap_ques->opt5_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'E') : '';
    //     // }


    //     foreach ($paper_questions as $pap_ques) {

    //         if ($pap_ques !== null && is_object($pap_ques)) {
    //             Storage::append('paper_' . $id . '.txt', $pap_ques->question . ' [' . $pap_ques->id . ']');
    //             // Storage::append('paper_' . $id . '.txt',  $pap_ques->question .  ' [' . $pap_ques->id . ']' . ' [' . $pap_ques->course_title . ']' . ' [' . $pap_ques->module_name . ']');


    //             Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt1));
    //             Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt2));
    //             Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt3));
    //             Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt4));
    //             Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt5));

    //             isset($pap_ques->opt1_status) && $pap_ques->opt1_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'A') : '';
    //             isset($pap_ques->opt2_status) && $pap_ques->opt2_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'B') : '';
    //             isset($pap_ques->opt3_status) && $pap_ques->opt3_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'C') : '';
    //             isset($pap_ques->opt4_status) && $pap_ques->opt4_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'D') : '';
    //             isset($pap_ques->opt5_status) && $pap_ques->opt5_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'E') : '';

    //         }else{
    //             return redirect()->route('paper-index')->with('success', 'Paper Created Successfully');

    //         }

    //     }
    //     return response()->download(storage_path('app/paper_' . $id . '.txt'));
    // }


    public function paperDownload(Request $request, $id)
    {
        $emp_code = auth()->user()->emp_id;

        $localIP = $_SERVER["REMOTE_ADDR"];
        $clientIP = $request->ip();
        $clientIP = gethostbyaddr($clientIP);

        $download_date = date('y-M-d H:i:s');
        $paperinfo = DB::table('qb_papers')
            ->where('qb_papers.id', '=', $id)
            ->select(
                'qb_papers.*',
                'qb_modules.id as moduleId',
                'qb_modules.module_name as moduleName',
                'programs.program_id as programId',
                'programs.program_name as programName'
            )
            ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_papers.module_id')
            ->leftJoin('programs', 'programs.program_id', '=', 'qb_papers.program_id')
            ->first();

        $paper_detail = [
            'emp_id' => $emp_code,
            'course_title' => isset($paperinfo) ? 'Module'.$paperinfo->modulename.' modlueId'.$paperinfo->moduleid.' Program'.$paperinfo->programname.' ProgramID'.$paperinfo->programid.' PaperId'.$paperinfo->id.' PaperCreatedDate'.$paperinfo->created_at : '',
            'uploaded_date' => $download_date,
            'page_name' => 'Qbank Download Paper',
            'paper_type' => 'objective',
            'ip' => $localIP,
            'sys_name' => $clientIP,
            'action' => 'Download'
        ];

        DB::table('online_paper_sub_log')->insert($paper_detail);

        $paper = DB::table('qb_paper_details')->where('paper_id', '=', $id)->pluck('question_id');
        $paper_questions = [];

        foreach ($paper as $pap) {
            $questions = DB::table('qb_questions')
                ->leftJoin('qb_answers', 'qb_answers.q_id', '=', 'qb_questions.id')
                ->leftJoin('courses', 'courses.course_id', '=', 'qb_questions.subject_id')
                ->leftJoin('qb_modules', 'qb_modules.id', '=', 'qb_questions.module_id')
                ->where('qb_questions.id', '=', $pap)
                ->where('qb_questions.DUPLICATION_STATUS', 'unique')
                ->select('qb_questions.*', 'qb_modules.module_name', 'courses.course_title', 'qb_answers.id as ans_id', 'qb_answers.q_id', 'qb_answers.opt1', 'qb_answers.opt1_status', 'qb_answers.opt2', 'qb_answers.opt2_status', 'qb_answers.opt3', 'qb_answers.opt3_status', 'qb_answers.opt4', 'qb_answers.opt4_status', 'qb_answers.opt5', 'qb_answers.opt5_status')
                ->first();
            array_push($paper_questions, $questions);
        }

        // Clear the file content before writing to prevent duplication
        Storage::put('paper_' . $id . '.txt', '');

        // Append paper questions without an initial line space
        foreach ($paper_questions as $index => $pap_ques) {
            if ($pap_ques !== null && is_object($pap_ques)) {
            // Start writing from the first question without a preceding newline
            if ($index === 0) {
                Storage::put('paper_' . $id . '.txt', $pap_ques->question . ' [' . $pap_ques->id . ']');
            } else {
                // Storage::append('paper_' . $id . '.txt', $pap_ques->question . ' [' . $pap_ques->id . ']');
                Storage::append('paper_' . $id . '.txt', "\n" . $pap_ques->question . ' [' . $pap_ques->id . ']');
            }
            Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt1));
            Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt2));
            Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt3));
            Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt4));
            Storage::append('paper_' . $id . '.txt', trim($pap_ques->opt5));

            isset($pap_ques->opt1_status) && $pap_ques->opt1_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'A') : '';
            isset($pap_ques->opt2_status) && $pap_ques->opt2_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'B') : '';
            isset($pap_ques->opt3_status) && $pap_ques->opt3_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'C') : '';
            isset($pap_ques->opt4_status) && $pap_ques->opt4_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'D') : '';
            isset($pap_ques->opt5_status) && $pap_ques->opt5_status == 1 ? Storage::append('paper_' . $id . '.txt', 'ANSWER: ' . 'E') : '';
        }else{
            return redirect()->route('paper-index')->with('success', 'Paper Created Successfully');

        }

        }

        return response()->download(storage_path('app/paper_' . $id . '.txt'));
    }


}
