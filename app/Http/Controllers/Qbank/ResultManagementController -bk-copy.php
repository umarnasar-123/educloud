<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ResultManagementController extends Controller
{
    public function index(Request $request)
    {
        //        if (isset($request->year)) {
        //            $data = DB::table('qb_results')
        //                ->leftJoin('students_enrollment_report', 'students_enrollment_report.student_id', '=', 'qb_results.student_id')
        //                ->leftJoin('qb_modules', 'qb_modules.id', '=','qb_results.module_id')
        //                ->where('qb_modules.year', '=', $request->year)
        //                ->select('qb_results.*', 'students_enrollment_report.student_id as std_id', 'students_enrollment_report.student_name', 'qb_modules.id as mod_id', 'qb_modules.module_name', 'qb_modules.year')
        //                ->get();
        //            dd($data);
        ////            $enrollments = DB::select("select a.class_code_id, a.student_id, a.student_name, b.semester_id
        ////            from students_enrollment_report a
        ////            LEFT JOIN student_course_registeration b on
        ////            a.student_id = b.student_id
        ////            where offer_no = 44156
        ////        ");
        ////            $data = DB::table('qb_results')
        ////            $enrollments = DB::table('students_enrollment_report')->where('class_code_id', $request->class_code_id)->get();
        ////            dd($enrollments);
        ////            return view('qbank.result.result', ['enrollments'=>$enrollments]);
        //        }else {
        return view('qbank.result.result');
        //        }
        //        return view('qbank.result.result');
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
            $getCombineName =
                ($request->program ? $request->program : '') . '-' .
                ($request->faculty ? $request->faculty : '') . '-' .
                ($request->offer_no ? $request->offer_no : '') . '-' .
                ($request->course_title ? $request->course_title : '');
            $datajsn = DB::table('all_offerings')->where('offer_no', $request->offer_no)->get();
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
            $paper = DB::table('qb_paper_questions_fest')->where('qb_fest_paper_id', '=', $id)->pluck('qb_questions_fest_id');
            $paper_questions = [];

            foreach ($paper as $pap) {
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
                    $questions->question_text = str_replace("&", "and", $questions->question_text);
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
                        ' [' . $pap_ques->question_id . ']' .  ' [Marks: ' . $pap_ques->question_marks . ' CLO: ' .   $pap_ques->question_q_clo_column .  ']';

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
                        if (isset($pap_ques->$optKey)) { // Check if the option is set
                            $prefix = chr(64 + $optNum) . ') '; // A), B), ..., E)
                            $value = trim($pap_ques->$optKey);

                            // Convert integer 0 to string "0"
                            if ($value === '0' || $value === 0) {
                                // Ensure the prefix is included
                                if (substr($value, 0, 3) !== $prefix) {
                                    $value = $prefix . '"0"';
                                } else {
                                    $value = $prefix . '"0"';
                                }
                            } else {
                                // Add prefix if not already present
                                if (substr($value, 0, 3) !== $prefix) {
                                    $value = $prefix . $value;
                                }
                            }

                            // Append the processed value to the file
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

            // $xml = new SimpleXMLElement('<quiz></quiz>');

            // foreach ($paper_questions as $pap_ques) {
            //     if ($pap_ques !== null && is_object($pap_ques)) {
            //         // Add a new question element
            //         $questionXML = $xml->addChild('question');
            //         $questionXML->addAttribute('type', 'multichoice');

            //         // Add question name and text
            //         $nameXML = $questionXML->addChild('name');
            //         $nameXML->addChild('text', htmlspecialchars($pap_ques->question_text));

            //         // Add question text
            //         $questiontextXML = $questionXML->addChild('questiontext', '', 'html');
            //         $markText = '';
            //         $cloText = '';

            //         if (!empty($pap_ques->question_marks)) {
            //             $markText .= ' [Marks: ' . $pap_ques->question_marks . ']';
            //         }

            //         if (!empty($pap_ques->question_q_clo_column)) {
            //             $cloText .= ' [CLO: ' . $pap_ques->question_q_clo_column . ']';
            //         }

            //         if (isset($pap_ques->image_id)) {
            //             // $imagePath = public_path('qbank/fest_image_upload/' . $pap_ques->image_name);
            //             $url = 'http://ums.hamdard.edu.pk/public/qbank/fest_image_upload/' . $pap_ques->image_name;
            //             $headers = get_headers($url, 1);
            //             // if (isset($url)) {
            //             // if (File::exists($imagePath)) {
            //             $mimeType =  $headers['Content-Type'];

            //             $imageData = base64_encode(file_get_contents($url));
            //             $imageSrc = "data:$mimeType;base64,$imageData";
            //             $imgTag = '<img width="450" height="150px" src="' . $imageSrc . '" />';
            //             // $questionXML->addChild('image', $imgTag);
            //             // }
            //             $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $imgTag . ' ' . $markText . ' ' . $cloText . ']]>');
            //         } else {
            //             $questiontextXML->addChild('text', '<![CDATA[' . $pap_ques->question_text . ' ' . $markText . ' ' . $cloText . ']]>');
            //         }

            //         // Add other necessary elements
            //         $questionXML->addChild('defaultgrade', '1.0000000');
            //         $questionXML->addChild('penalty', '0.0000000');
            //         $questionXML->addChild('hidden', '0');
            //         $questionXML->addChild('single', 'true');
            //         $questionXML->addChild('shuffleanswers', 'true');
            //         $questionXML->addChild('answernumbering', 'abc');

            //         // Image handling

            //         // Options
            //         foreach (range(1, 5) as $optNum) {
            //             $optKey = 'opt' . $optNum;
            //             if (!empty($pap_ques->$optKey)) {
            //                 $answerXML = $questionXML->addChild('answer');
            //                 $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
            //                 $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
            //                 $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
            //             }
            //         }

            //         // foreach (range(1, 5) as $optNum) {
            //         //     $optKey = 'opt' . $optNum;
            //         //     if (!empty($pap_ques->$optKey)) {
            //         //         $answerXML = $questionXML->addChild('answer');
            //         //         $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
            //         //         $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $pap_ques->$optKey . ']]>'));
            //         //         $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
            //         //     }
            //         // }

            //         // foreach (range(1, 5) as $optNum) {
            //         //     $optKey = 'opt' . $optNum; // opt1, opt2, ..., opt5
            //         //     if (!empty($pap_ques->$optKey)) {
            //         //         $answerXML = $questionXML->addChild('answer');

            //         //         // Check and convert zero to string "0"
            //         //         $value = $pap_ques->$optKey;
            //         //         if ($value === '0' || $value === 0) {
            //         //             $value = '"0"'; // Replace integer 0 with string "0"
            //         //         }

            //         //         // Add the answer attributes and child nodes
            //         //         $answerXML->addAttribute('fraction', $pap_ques->{'opt' . $optNum . '_status'} ? '100' : '0');
            //         //         $answerXML->addChild('text', htmlspecialchars('<![CDATA[' . $value . ']]>'));
            //         //         $answerXML->addChild('feedback', '<text></text>'); // Assuming feedback is empty
            //         //     }
            //         // }

            //         // Correct answer handling
            //         $correctAnswer = '';
            //         foreach (['opt1_status' => 'A', 'opt2_status' => 'B', 'opt3_status' => 'C', 'opt4_status' => 'D', 'opt5_status' => 'E'] as $optStatus => $answer) {
            //             if (isset($pap_ques->$optStatus) && $pap_ques->$optStatus == 1) {
            //                 $correctAnswer .= 'ANSWER: ' . $answer . ' ';
            //             }
            //         }
            //         $questionXML->addChild('correct_answer', trim($correctAnswer));
            //     }
            // }

            // // Save XML to a file
            // $xmlContent = $xml->asXML();
            // $xmlContent = str_replace("&lt;", "<", $xmlContent);
            // $xmlContent = str_replace("&gt;", ">", $xmlContent);
            // $xmlContent = str_replace("A) ", "", $xmlContent);
            // $xmlContent = str_replace("B) ", "", $xmlContent);
            // $xmlContent = str_replace("C) ", "", $xmlContent);
            // $xmlContent = str_replace("D) ", "", $xmlContent);
            // $xmlContent = str_replace("E) ", "", $xmlContent);
            $xmlContent = str_replace("Please See Your Question on this url", "Please See Your Question on this image", 1);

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

    public function storeOrUpdate(Request $request)
    {
               dd($request->all());

        $emp = Auth::user()->emp_id;



        if (isset($request->theory_marks) && $request->theory_marks) {

            DB::table('qb_results')->updateOrInsert(
                ['student_id' => $request->student_id, 'course_id' => $request->course_id, 'class_code_id' => $request->class_code_id], // Search criteria using multiple unique columns
                ['class_code_id' => $request->class_code_id, 'student_id' => $request->student_id, 'course_id' => $request->course_id, 'theory_marks' => $request->theory_marks, 'entry_by' => $emp, 'updated_by' => $emp] // Column and value pairs to insert or update
            );
            $data = DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->first();
            $total_marks = $data->theory_marks + $data->opse_marks + $data->ie_marks;
            //dd($total_marks);
            $status = 'Pass';
            if ($total_marks < 250 / 2) {
                $status = 'Fail';
            }
            DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->update(['total_marks' => $total_marks, 'status' => $status]);
        } else if (isset($request->ospe_marks) && $request->ospe_marks) {
            DB::table('qb_results')->updateOrInsert(
                ['student_id' => $request->student_id, 'course_id' => $request->course_id], // Search criteria using multiple unique columns
                ['class_code_id' => $request->class_code_id, 'student_id' => $request->student_id, 'course_id' => $request->course_id, 'opse_marks' => $request->ospe_marks, 'entry_by' => $emp, 'updated_by' => $emp] // Column and value pairs to insert or update
            );
            $data = DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->first();
            $total_marks = $data->theory_marks + $data->opse_marks + $data->ie_marks;
            //dd($total_marks);
            $status = 'Pass';
            if ($total_marks < 250 / 2) {
                $status = 'Fail';
            }
            DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->update(['total_marks' => $total_marks, 'status' => $status]);
        } else if (isset($request->ie_marks) && $request->ie_marks) {
            DB::table('qb_results')->updateOrInsert(
                ['student_id' => $request->student_id, 'course_id' => $request->course_id], // Search criteria using multiple unique columns
                ['class_code_id' => $request->class_code_id, 'student_id' => $request->student_id, 'course_id' => $request->course_id, 'ie_marks' => $request->ie_marks, 'entry_by' => $emp, 'updated_by' => $emp] // Column and value pairs to insert or update
            );
            $data = DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->first();
            $total_marks = $data->theory_marks + $data->opse_marks + $data->ie_marks;
            //dd($total_marks);
            $status = 'Pass';
            if ($total_marks < 250 / 2) {
                $status = 'Fail';
            }
            DB::table('qb_results')
                ->where('student_id', '=', $request->student_id)
                ->where('course_id', '=', $request->course_id)
                ->where('class_code_id', '=', $request->class_code_id)
                ->update(['total_marks' => $total_marks, 'status' => $status]);
        }

        //        dd($data);
    }
    public function subject_result(Request $request)
    {
        if (isset($request->class_code_id)) {
            $enrollments = DB::select("select a.class_code_id, a.student_id, a.student_name, b.semester_id
            from students_enrollment_report a
            LEFT JOIN student_course_registeration b on
            a.student_id = b.student_id
            where offer_no = 44156
        ");
            //            $enrollments = DB::table('students_enrollment_report')->where('class_code_id', $request->class_code_id)->get();
            //            dd($enrollments);
            return view('qbank.result.subject_result', ['enrollments' => $enrollments]);
        } else {
            return view('qbank.result.subject_result');
        }
    }

    public function importMarks()
    {
        $data['emp_id'] = Auth::user()->emp_id;
        $data['programs'] = DB::table('programs')->get();
        $data['getEmployeeCategory'] = DB::table('employees')->where('emp_id', $data['emp_id'])->first();
        return view('qbank.result.import_marks', $data);
    }
    public function importMarksPost(Request $request)
    {
        //dd($request);
        $emp = Auth::user()->emp_id;
        $file = $request->file('file');
        if ($file) {
            $filePath = $file->storeAs('uploads', $file->getClientOriginalName());
            $data = Excel::toArray([], $filePath);
            //            dd($data);
            $checkValues = DB::table('qb_results')
                ->where('module_id', '=', $request->module_id)
                ->where('course_id', '=', $request->subject_id)
                ->first();
            foreach ($data[0] as $key => $items) {
                //                while ($key != 0) {
                //                    dd($items);

                //                    dd($checkValues);
                if ($checkValues == null) {

                    if ($request->result_type == 'theory') {
                        $values = array(
                            'student_id' => $items[1],
                            'module_id' => $request->module_id,
                            'course_id' => $request->subject_id,
                            'theory_marks' => $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }
                    if ($request->result_type == 'ospe') {
                        $values = array(
                            'student_id' => $items[1],
                            'module_id' => $request->module_id,
                            'course_id' => $request->subject_id,
                            'opse_marks' => $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }
                    if ($request->result_type == 'ie') {

                        $values = array(
                            'student_id' => $items[1],
                            'module_id' => $request->module_id,
                            'course_id' => $request->subject_id,
                            'ie_marks' => $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }

                    DB::table('qb_results')->insert($values);
                } else {
                    //                        dd("here");
                    $stdValues = DB::table('qb_results')
                        ->where('module_id', '=', $request->module_id)
                        ->where('course_id', '=', $request->subject_id)
                        ->where('student_id', '=', $items[1])
                        ->first();
                    //                        dd($stdValues);
                    if ($request->result_type == 'theory') {
                        $values = array(
                            'theory_marks' => $stdValues->theory_marks + $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }
                    if ($request->result_type == 'ospe') {
                        $values = array(
                            'opse_marks' => $stdValues->opse_marks + $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }
                    if ($request->result_type == 'ie') {

                        $values = array(
                            'ie_marks' => $stdValues->ie_marks + $items[7],
                            'entry_by' => $emp,
                            'offer_no' => 46514,
                            'updated_at' => Carbon::now(),
                            'status' => 'Test',
                        );
                    }
                    //                        dd($values);

                    DB::table('qb_results')
                        ->where('module_id', '=', $request->module_id)
                        ->where('course_id', '=', $request->subject_id)
                        ->where('student_id', '=', $items[1])
                        ->update($values);
                }
                //                }
            }
            //            dd('there');

            //            DB::table('qb_results')->updateOrInsert(
            //                ['student_id' => $request->student_id, 'course_id' => $request->course_id, 'class_code_id' => $request->class_code_id], // Search criteria using multiple unique columns
            //                ['class_code_id'=>$request->class_code_id,'student_id' => $request->student_id, 'course_id' => $request->course_id,'theory_marks' => $request->theory_marks, 'entry_by' => $emp, 'updated_by'=>$emp] // Column and value pairs to insert or update
            //            );
        }

        return redirect()->back();
    }

    // get sub subject
    function getSubSubjectbyCourseId(Request $request) {
        // dd($request->all());

        $subSubjects = DB::table('qb_sub_subjects')

                //    ->leftJoin('qb_sub_subjects', 'qb_sub_subjects.subject_id', '=','qb_subjects.course_id')
        ->where('qb_sub_subjects.subject_id', '=', $request->subject_id)

        ->get();




        // dd($subSubjects);
        return response()->json($subSubjects);
    }

    public function getStudentsbyOfferNo(Request $request)
    {
        // Check if request is empty, if yes, redirect back
        if (!$request->all()) {
            return redirect()->back();
        } else {
            $data['emp_id'] = Auth::user()->emp_id;


            // Fetch OSPE marks
            $query = DB::table('qb_subject_marks')
                ->where('module_id', $request->module_id)
                ->where('program_id', $request->program_id)
                ->where('subject_id', $request->subject_id);

            if ($request->has('sub_subject_id')) {
                $query->where('sub_subject_id', $request->sub_subject_id);
            }

            $data['getOspeMarks'] = $query->first();

            // Fetch students by offer number
            $data['getStudentbyOfferNo'] = DB::table('student_course_registeration')
                ->leftJoin('students_enrollment', 'students_enrollment.student_id', '=', 'student_course_registeration.student_id')
                ->where('student_course_registeration.offer_no', $request->offer_no)
                ->whereNotNull('student_course_registeration.class_code_id')
                ->select(
                    'student_course_registeration.student_id as studentid',
                    'students_enrollment.student_name',
                    'student_course_registeration.class_code_id as classCodeId',
                    'student_course_registeration.offer_no as offerNo'
                )
                // ->limit(4)
                ->get();

            // Fetch program name
            $data['programName'] = DB::table('programs')
                ->where('program_id', $request->program_id)
                ->first();

            $data['courseTitle'] = DB::table('courses')
            ->where('course_id', $request->subject_id)
            ->first();
            // Fetch module name
            $data['moduleName'] = DB::table('qb_modules')
                ->where('id', $request->module_id)
                ->first();

            // Debug output for getStudentbyOfferNo
            // dd($data['getStudentbyOfferNo'],$data['moduleName'],$data['programName'] ,$data['getOspeMarks'], $data['courseTitle']);

            // Return view with data
            return view('qbank.result.Teache-upload-ospe-marks', $data);
        }
    }

}
