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

    // public function storeOrUpdate(Request $request)
    // {
    //         //    dd($request->all());

    //            $student_ids = $request->input('student_ids');
    //            $student_names = $request->input('student_names');
    //            $entered_opse_marks = $request->input('entered_opse_marks');
    //            $subject_ospe_marks_id =(int)$request->input('subject_ospe_marks_id');
    //         //    dd($student_ids, $student_names,$entered_opse_marks );
    //     $emp = Auth::user()->emp_id;

    //     $total_marks_of_subject = DB::table('qb_subject_marks')
    //     ->where('id',$subject_ospe_marks_id )
    //     ->first();
    //     // dd($total_marks_of_subject);
    //     foreach ($student_ids as $index => $student_id) {
    //         // Find the student by ID
    //         // $student = Student::find($student_id);
    //         if (isset($student) && $student) {
    //             DB::table('qb_results')->updateOrInsert(
    //                 [
    //                     'student_id' => $student_id,
    //                     'course_id' => $request->course_id,
    //                     'program_id' => $request->program_id,
    //                     'offer_no' => $request->offer_no,
    //                     'module_id' => $request->module_id,
    //                     'class_code_id' => $request->class_code_ids,
    //                 ], // Search criteria using multiple unique columns
    //                 [
    //                     'student_id' => $student_id,
    //                     'course_id' => $request->course_id,
    //                     'program_id' => $request->program_id,
    //                     'offer_no' => $request->offer_no,
    //                     'module_id' => $request->module_id,
    //                     'class_code_id' => $request->class_code_ids,
    //                     'opse_marks' => $entered_opse_marks[$index],
    //                     'entry_by' => $emp,
    //                     'updated_by' => $emp,
    //                     'created_at' => Carbon::now(),
    //                     'updated_at' => Carbon::now(),
    //                 ] // Column and value pairs to insert or update
    //             );
    //             $data = DB::table('qb_results')
    //             ->where([
    //                 'student_id' => $student_id,
    //                 'course_id' => $request->course_id,
    //                 'program_id' => $request->program_id,
    //                 'offer_no' => $request->offer_no,
    //                 'module_id' => $request->module_id,
    //                 'class_code_id' => $request->class_code_ids
    //             ])->first();

    //         $total_obtain_marks = ($data->theory_marks ?? 0) + ($data->opse_marks ?? 0) + ($data->ie_marks ?? 0);

    //         // Debugging purpose
    //         // dd($total_obtain_marks);

    //         // Default status
    //         $status = 'Pass';

    //         // Check if total_marks_of_subject is set and not null
    //         if (isset($total_marks_of_subject) && $total_marks_of_subject) {
    //             if ($total_obtain_marks < ($total_marks_of_subject->total_marks / 2)) {
    //                 $status = 'Fail';
    //             }
    //         }

    //             DB::table('qb_results')
    //             ->where([
    //                 'student_id' => $student_id,
    //                 'course_id' => $request->course_id,
    //                 'program_id' => $request->program_id,
    //                 'offer_no' => $request->offer_no,
    //                 'module_id' => $request->module_id,
    //                 'class_code_id' => $request->class_code_ids
    //             ])
    //             ->update(['total_marks' => $total_obtain_marks, 'status' => $status]);
    //         }


    //     }





    //     //        dd($data);
    // }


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
        $data['flagForViewUpload'] = 'upload';
        $data['emp_id'] = Auth::user()->emp_id;
        $data['programs'] = DB::table('programs')->get();
        $data['getEmployeeCategory'] = DB::table('employees')->where('emp_id', $data['emp_id'])->first();
        return view('qbank.result.import_marks', $data);
    }

    public function ViewImportMarks()
    {
        $data['flagForViewUpload'] = 'view';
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
        // dd($request->all());
        // dd($request->year);
        // dd($request->flagForViewUpload);
        if (!$request->all()) {
            return redirect()->back();
        } else {
            $data['emp_id'] = Auth::user()->emp_id;
            $data['module_year'] =$request->year;
            $data['getCategoryEmp'] = Auth::user();
            // dd($data['getCategoryEmp']->category);
            // Fetch OSPE marks
            $query = DB::table('qb_subject_marks')
                ->where('module_id', $request->module_id)
                ->where('program_id', $request->program_id)
                ->where('subject_id', $request->subject_id)
                ->where('offer_no', $request->offer_no);

            if ($request->has('sub_subject_id')) {
                $query->where('sub_subject_id', $request->sub_subject_id);
            }

            if($data['getCategoryEmp']->category != 'Non Teaching') {
                $data['getTheoryAndIeMarks'] = $query->first();

            } else if($data['getCategoryEmp']->category != 'Teaching' ) {
                $data['getOspeMarks'] = $query->first();


            }

            // dd($data['getTheoryAndIeMarks']);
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

            if($data['getCategoryEmp']->category != 'Non Teaching') {
                $data['flagForViewUpload'] = base64_decode($request->flagForViewUpload) ?? '';

                return view('qbank.result.exam-dept-upload-ospe-marks', $data);
            } else if($data['getCategoryEmp']->category != 'Teaching' ) {
                return view('qbank.result.Teache-upload-ospe-marks', $data);

            }

        }
    }



    public function storeOrUpdate(Request $request)
    {
        // dd($request->all());

        $student_ids = $request->input('student_ids');
        // dd($student_ids);
        $module_year = $request->input('module_year');
        $class_code_id = $request->input('class_code_id');
        $student_names = $request->input('student_names');
        $entered_opse_marks = $request->input('entered_opse_marks');
        $entered_ie_marks = $request->input('entered_ie_marks');
        // dd($entered_opse_marks);
        $subject_ospe_marks_id = (int)$request->input('subject_ospe_marks_id');

        $emp = Auth::user()->emp_id;

        // $total_marks_of_subject = DB::table('qb_subject_marks')
        //     ->where('id', $subject_ospe_marks_id)
        //     ->first();
        $query = DB::table('qb_subject_marks')
        ->where('module_id', $request->module_id)
        ->where('program_id', $request->program_id)
        ->where('subject_id', $subject_ospe_marks_id)
        ->where('offer_no', $request->offer_no);

        if ($request->has('sub_subject_id')) {
            $query->where('sub_subject_id', $request->sub_subject_id);
        }

        $total_marks_of_subject = $query->first();

        // Debugging purpose
        // dd($total_marks_of_subject);

        foreach ($student_ids as $index => $student_id) {
            // Find the student by ID
            // dd($index);
            $student = DB::table('student_course_registeration')->where('student_id', $student_id)->first();

            // Debugging purpose
            // dd($student);

            if (isset($student) && $student) {
                $exists = DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null
                    ])->exists();

                // Debugging purpose
                // dd($exists);

                if ($exists) {
                    // Update the record


                    $updateData = [
                        'opse_marks' => $entered_opse_marks[$index], // Use the correct key for opse marks
                        'ie_marks' => $entered_ie_marks[$index], // Use the correct key for ie marks
                        'updated_at' => Carbon::now(),
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null


                    ];

                    if (isset($total_marks_of_subject->opse_marks) || !empty($total_marks_of_subject->opse_marks) || !is_null($total_marks_of_subject->opse_marks)) {
                        $updateData['updated_by']  = $emp;
                    }else{
                        $updateData['entry_by'] = $emp;
                        $updateData['created_at'] = Carbon::now();
                    }

                    DB::table('qb_results')
                        ->where([
                            'student_id' => $student_id,
                            'course_id' => $request->course_id,
                            'program_id' => $request->program_id,
                            'offer_no' => $request->offer_no,
                            'module_id' => $request->module_id,
                            'class_code_id' => $class_code_id,
                            'module_year' => $module_year,

                        ])->update($updateData);
                } else {
                    // Insert a new record
                    DB::table('qb_results')->insert([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'opse_marks' => $entered_opse_marks[$index], // Use the correct key for opse marks
                        'ie_marks' => $entered_ie_marks[$index], // Use the correct key for ie marks
                        'entry_by' => $emp,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null,
                        'module_year' => $module_year,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }

                $data = DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null
                    ])->first();

                $total_obtain_marks = ($data->theory_marks ?? 0) + ($data->opse_marks ?? 0) + ($data->ie_marks ?? 0);

                // Debugging purpose
                // dd($total_obtain_marks);

                // Default status
                $status = 'Pass';

                // Check if total_marks_of_subject is set and not null
                if (isset($total_marks_of_subject) && $total_marks_of_subject) {
                    if ($total_obtain_marks < ($total_marks_of_subject->total_marks / 2)) {
                        $status = 'Fail';
                    }
                }

                DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null
                    ])
                    ->update(['total_marks' => $total_obtain_marks, 'status' => $status]);
            }
        }

        return redirect()->back()->with('success', 'Record has been added successfully!');
    }


    // examp upload marks theory and ie =====================
    public function examDeptStoreOrUpdate(Request $request)
    {
        // dd($request->all());

        $student_ids = $request->input('student_ids');
        // dd($student_ids);
        $module_year = $request->input('module_year');
        $class_code_id = $request->input('class_code_id');
        $student_names = $request->input('student_names');
        $entered_theory_marks = $request->input('entered_theory_marks');
        // dd($entered_opse_marks);
        $subject_theory_ie_marks_id = (int)$request->input('subject_theory_ie_marks_id');

        $emp = Auth::user()->emp_id;

        // $total_marks_of_subject = DB::table('qb_subject_marks')
        //     ->where([
        //         'id','=>', $subject_theory_ie_marks_id,
        //         'program_id' => $request->program_id,
        //         'offer_no' => $request->offer_no,
        //         'module_id' => $request->module_id
        //     ])
        //     ->first();
            $query = DB::table('qb_subject_marks')
            ->where('module_id', $request->module_id)
            ->where('program_id', $request->program_id)
            ->where('subject_id', $subject_theory_ie_marks_id)
            ->where('offer_no', $request->offer_no);

            if ($request->has('sub_subject_id')) {
                $query->where('sub_subject_id', $request->sub_subject_id);
            }

            $total_marks_of_subject = $query->first();

        // Debugging purpose
        // dd($total_marks_of_subject);

        foreach ($student_ids as $index => $student_id) {
            // Find the student by ID
            // dd($index);
            $student = DB::table('student_course_registeration')->where('student_id', $student_id)->first();

            // Debugging purpose
            // dd($student);

            if (isset($student) && $student) {
                $exists = DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null
                    ])->exists();

                // Debugging purpose
                // dd($exists);

                if ($exists) {
                    // Update the record
                    $updateData = [
                        'theory_marks' => $entered_theory_marks[$index], // Use the correct key for theory marks
                        'updated_at' => Carbon::now(),
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null
                    ];

                    if (isset($total_marks_of_subject->ie_marks) || !empty($total_marks_of_subject->ie_marks) || !is_null($total_marks_of_subject->ie_marks) || !is_null($total_marks_of_subject->theory_marks) || isset($total_marks_of_subject->theory_marks) || !empty($total_marks_of_subject->theory_marks)) {
                        $updateData['updated_by_ex_dept']  = $emp;
                    }else{
                        $updateData['enter_by_ex_dept'] = $emp;
                        $updateData['created_at'] = Carbon::now();
                    }

                    DB::table('qb_results')
                        ->where([
                            'student_id' => $student_id,
                            'course_id' => $request->course_id,
                            'program_id' => $request->program_id,
                            'offer_no' => $request->offer_no,
                            'module_id' => $request->module_id,
                            'class_code_id' => $class_code_id,
                            'module_year' => $module_year,
                        ])->update($updateData);

                } else {
                    // Insert a new record
                    DB::table('qb_results')->insert([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'theory_marks' => $entered_theory_marks[$index], // Use the correct key for theory marks
                        'enter_by_ex_dept' => $emp,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null,
                        'module_year' => $module_year,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }

                $data = DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null

                    ])->first();

                $total_obtain_marks = ($data->theory_marks ?? 0) + ($data->opse_marks ?? 0) + ($data->ie_marks ?? 0);

                // Debugging purpose
                // dd($total_obtain_marks);

                // Default status
                $status = 'Pass';

                // Check if total_marks_of_subject is set and not null
                if (isset($total_marks_of_subject) && $total_marks_of_subject) {
                    if ($total_obtain_marks < ($total_marks_of_subject->total_marks / 2)) {
                        $status = 'Fail';
                    }
                }

                DB::table('qb_results')
                    ->where([
                        'student_id' => $student_id,
                        'course_id' => $request->course_id,
                        'program_id' => $request->program_id,
                        'offer_no' => $request->offer_no,
                        'module_id' => $request->module_id,
                        'class_code_id' => $class_code_id,
                        'module_year' => $module_year,
                        'sub_subject_id' => $request->sub_subject_id ?  $request->sub_subject_id : null

                    ])
                    ->update(['total_marks' => $total_obtain_marks, 'status' => $status]);
            }
        }

        return redirect()->back()->with('success', 'Record has been added successfully!');
    }



    // rejection qbank result marks
    public function rejectionsResultQbankMarks(Request $request){
        $resultIds = $request->input('resultIds');
        $resultIds =json_encode($resultIds);
        dd($resultIds, 'ddddadasd');
    }

    // approval qbank result marks
    public function approvalsResultQbankMarks(Request $request){
        dd($request->all());
        $resultIds = $request->input('resultIds');
        $resultIds =json_encode($resultIds);
        $studentids = $request->input('studentids');
        $studentids =json_encode($studentids);
        dd($resultIds, $studentids,'ddddadasd');
    }

}
