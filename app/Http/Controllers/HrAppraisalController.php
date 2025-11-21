<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HrAppraisalController extends Controller
{

    public function Appraisal_Filled_List(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        // dd($userprofile);
        return view("hr_appraisal.appraisal_filled_list", ['userprofile' => $userprofile]);
    }

    public function hrAppraisal(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_category = $userprofile->category;

        if ($emp_category == 'Non Teaching') {
            return view("hr_appraisal.hr_appraisal")->with(['userprofile' => $userprofile]);
        } else {
            return view('hr_appraisal.teaching_instructions_par', ['userprofile' => $userprofile]);
        }
    }

    public function hrAppraisalPost(Request $request)
    {
        $formattedDate = date('Y-m-d', strtotime($request->date));
        $curent_time = date("Y-m-d");
        $userprofile = $request->session()->get('userinfo');
        // dd($userprofile->category);
        $input = $request->all();

        $year_from = date('Y');
        $year_to = date('Y') + 1;
        $result = "$year_from-$year_to";



        try {
            DB::beginTransaction();
            $emp_id = $request->emp_id;
            $existing_record = DB::select("SELECT id FROM hr_appraisals WHERE emp_id = ?", [$emp_id]);
            if (!empty($existing_record)) {
                return back()->with('error', 'You have already submitted an appraisal with this employee ID.');
            }

            $existing_hierarchy = DB::table('hr_appraisal_hierarchy')
                ->where('emp_id', $emp_id)
                ->first();


            if (empty($existing_hierarchy)) {
                if ($userprofile->project_id === 4) {
                    if ($userprofile->category === "Non Teaching") {
                        $leave_hierarchy = DB::table('leave_hierarchy')
                            ->where('emp_id', $emp_id)
                            ->where('level_no', 1)
                            ->first();
                        $lastId = DB::table('hr_appraisal_hierarchy')->max('id');
                        $newId = $lastId + 1;
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'id' => $newId, // Auto-incremented
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 1,
                            'level_emp_id' => $leave_hierarchy ? $leave_hierarchy->level_id : 1006196, // Level 1 from leave_hierarchy
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        // Add Level 2
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'id' => $newId + 1,
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 2,
                            'level_emp_id' => 1005090, // Hardcoded Level 2
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                } else {
                    if ($userprofile->category === "Non Teaching") {
                        $leave_hierarchy = DB::table('leave_hierarchy')
                            ->where('emp_id', $emp_id)
                            ->where('level_no', 1)
                            ->first();

                        $lastId = DB::table('hr_appraisal_hierarchy')->max('id');

                        $newId = $lastId + 1;


                        DB::table('hr_appraisal_hierarchy')->insert([
                            'id' => $newId, // Auto-incremented
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 1,
                            'level_emp_id' => $leave_hierarchy ? $leave_hierarchy->level_id : 1006196, // Level 1 from leave_hierarchy
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        // level 2
                        $dean = DB::table('deans')
                            ->where('project_id', $userprofile->project_id)
                            ->where('faculty_id', $userprofile->faculty_id)
                            ->first();
                        if ($dean) {
                            DB::table('hr_appraisal_hierarchy')->insert([
                                'id' => $newId + 1,
                                'emp_id' => $emp_id,
                                'project_id' => $userprofile->project_id,
                                'faculty_id' => $userprofile->faculty_id,
                                'department_id' => $userprofile->department_id,
                                'emp_category' => $userprofile->category,
                                'level_no' => 2,
                                'level_emp_id' => $dean->emp_id, // Dean's emp_id
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }




            $ha_id = DB::table('hr_appraisals')->insertGetId([
                'emp_id' => $emp_id,
                'hereby' => $request->hereby,
                'emp_name' => $request->emp_name,
                'position' => $request->desig,
                'appraisal_type' => 'annual',
                'nature_of_employment' => $request->nature_emp,
                'department' => $request->dept,
                'academic_qualification' => $request->last_academic_qualification,
                'pay_grade' => $request->grade,
                'appointment_date' => $request->employment_date,
                'payscale' => $request->payscale,
                'sub_date' => $request->date_sub,
                'appraisal_year' => $result,
                'created_at' => $curent_time,
                'created_by' => Auth::user()->emp_id,
                'updated_at' => $curent_time,
                'emp_category' => $userprofile->category,
                'status' => 'pending',
            ]);

            // Courses /Trainings
            if (!empty($request->training)) {
                foreach ($request->training as $index => $item) {
                    DB::table('hr_appraisal_details')->insert([
                        'ha_id' => $ha_id,
                        'type' => 'training',
                        'course_details' => $item['courses'],
                        'institute_name' => $item['institute'],
                        'from_date' => $item['from_date'],
                        'to_date' => $item['till_date'],
                    ]);
                }
            }
            // past targets
            if (!empty($request->targets)) {
                foreach ($request->targets as $index => $item) {
                    // dd($item);

                    DB::table('hr_appraisal_details')->insert([
                        'ha_id' => $ha_id,
                        'type' => 'targets',
                        'target_title' => $item['target'],
                        'target_resourses' => $item['resources'],
                        'target_completion_date' => $item['completion'],
                        'target_impact' => $item['impact'],
                        'target_reason' => $item['reason'],
                    ]);

                }
            }

            // job description
            if (!empty($request->job)) {
                foreach ($request->job as $index => $item) {
                    // dd($item);

                    DB::table('hr_appraisal_details')->insert([
                        'ha_id' => $ha_id,
                        'type' => 'Job Description',
                        'job_description' => $item['description'],
                    ]);

                }
            }
            // future targets
            if (!empty($request->future_targets)) {
                foreach ($request->future_targets as $index => $item) {
                    // dd($item);

                    DB::table('hr_appraisal_details')->insert([
                        'ha_id' => $ha_id,
                        'type' => 'future targets',
                        'future_target_title' => $item['future_target'],
                        'future_target_strength' => $item['strength'],
                        'future_target_impact' => $item['future_impact'],
                        'future_commitments' => $item['future_commitment'],
                        'future_target_trainings' => $item['future_training'],
                    ]);

                }
            }
            // // dd($request->future_job);
            // future job description
            if (!empty($request->future_targets)) {
                foreach ($request->future_job as $index => $item) {
                    // dd($item);

                    DB::table('hr_appraisal_details')->insert([
                        'ha_id' => $ha_id,
                        'type' => 'future Job Description',
                        'future_job_description' => $item['description'],
                    ]);

                }
            }

            // dd($ha_id);
            DB::commit();
            return redirect('/appraisal/list')->with('success', 'Appraisal submitted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your request: ' . $e->getMessage());
        }

    }

    public function hrTeachingAppraisalPost(Request $request)
    {

        $formattedDate = date('Y-m-d', strtotime($request->date));
        $curent_time = date("Y-m-d");
        $userprofile = $request->session()->get('userinfo');
        $input = $request->all();

        $curreentDate = date('Y-m-d');
        // dd($curreentDate);
        $year_from = date('Y');
        $year_to = date('Y') + 1;
        $result = "$year_from-$year_to";



        try {
            DB::beginTransaction();
            $emp_id = $request->emp_id;
            $existing_record = DB::select("SELECT id FROM hr_appraisals WHERE emp_id = ?", [$emp_id]);
            if (!empty($existing_record)) {
                return back()->with('error', 'You have already submitted an appraisal with this employee ID.');
            }

            $existing_hierarchy = DB::table('hr_appraisal_hierarchy')
                ->where('emp_id', $emp_id)
                ->first();


            if (empty($existing_hierarchy)) {
                if ($userprofile->project_id === 4) {
                    if ($userprofile->category === "Teaching") {
                        $leave_hierarchy = DB::table('leave_hierarchy')
                            ->where('emp_id', $emp_id)
                            ->where('level_no', 1)
                            ->first();
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 1,
                            'level_emp_id' => $leave_hierarchy->level_id, // Level 1 from leave_hierarchy
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        // level 2
                        // $leave_hierarchy_l2 = DB::table('leave_hierarchy')
                        //     ->where('emp_id', $emp_id)
                        //     ->where('level_no', 2)
                        //     ->first();

                        $dean = DB::table('deans')
                            ->where('project_id', $userprofile->project_id)
                            ->where('faculty_id', $userprofile->faculty_id)
                            ->first();
                        // if ($leave_hierarchy_l2->level_id === $dean->emp_id) {
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 2,
                            'level_emp_id' => $dean->emp_id, // Level 2 from dean table
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        // } else {
                        //     DB::table('hr_appraisal_hierarchy')->insert([
                        //         'emp_id' => $emp_id,
                        //         'project_id' => $userprofile->project_id,
                        //         'faculty_id' => $userprofile->faculty_id,
                        //         'department_id' => $userprofile->department_id,
                        //         'emp_category' => $userprofile->category,
                        //         'level_no' => 2,
                        //         'level_emp_id' => $leave_hierarchy_l2->level_id, // Level 2 from leave_hierarchy
                        //         'created_at' => now(),
                        //         'updated_at' => now(),
                        //     ]);
                        // }

                        //level 3
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 3,
                            'level_emp_id' => 1005090, // Hardcoded Level 3
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                } else {
                    $leave_hierarchy = DB::table('leave_hierarchy')
                        ->where('emp_id', $emp_id)
                        ->where('level_no', 1)
                        ->first();
                    $lastId = DB::table('hr_appraisal_hierarchy')->max('id');

                    $newId = $lastId + 1;
                    // dd($leave_hierarchy);
                    DB::table('hr_appraisal_hierarchy')->insert([
                        'id' => $newId,
                        'emp_id' => $emp_id,
                        'project_id' => $userprofile->project_id,
                        'faculty_id' => $userprofile->faculty_id,
                        'department_id' => $userprofile->department_id,
                        'emp_category' => $userprofile->category,
                        'level_no' => 1,
                        'level_emp_id' => $leave_hierarchy->level_id, // Level 1 from leave_hierarchy
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    // level 2
                    $dean = DB::table('deans')
                        ->where('project_id', $userprofile->project_id)
                        ->where('faculty_id', $userprofile->faculty_id)
                        ->first();
                    if ($dean) {
                        DB::table('hr_appraisal_hierarchy')->insert([
                            'id' => $newId + 1,
                            'emp_id' => $emp_id,
                            'project_id' => $userprofile->project_id,
                            'faculty_id' => $userprofile->faculty_id,
                            'department_id' => $userprofile->department_id,
                            'emp_category' => $userprofile->category,
                            'level_no' => 2,
                            'level_emp_id' => $dean->emp_id, // Dean's emp_id
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

            }


            $ha_id = DB::table('hr_appraisals')->insertGetId([
                'emp_id' => $emp_id,
                'hereby' => $request->hereby,
                'emp_name' => $request->emp_name,
                'position' => $request->designation,
                'appraisal_type' => $request->appraisal_type,
                'nature_of_employment' => $request->nature_emp,
                'department' => $request->dept,
                'academic_qualification' => $request->last_academic_qualification,
                'appointment_date' => $request->employment_date,
                'pay_grade' => $request->pay_grade,
                'payscale' => $request->payscale,
                'sub_date' => $request->date_sub,
                'appraisal_year' => $result,
                'created_at' => $curent_time,
                'created_by' => Auth::user()->emp_id,
                'updated_at' => $curent_time,
                'emp_category' => $userprofile->category,
                'status' => 'pending',
            ]);

            $maxIdResult = DB::select("SELECT MAX(ID) AS max_id FROM HR_APPRAISAL_TEACHING_DETAILS");
            $currentMaxId = $maxIdResult[0]->max_id ?? 0; // if null, start at 0

            if (!empty($request->training)) {
                foreach ($request->training as $index => $item) {
                    // dd($index, $item);
                    $currentMaxId++; // increment ID

                    DB::table('hr_appraisal_teaching_details')->insert([
                        'id' => $currentMaxId,
                        'ha_id' => $ha_id,
                        'type' => 'training',
                        'course_details' => $item['course'],
                        'institute_name' => $item['institute'],
                        'from_date' => $item['from_date'],
                        'to_date' => $item['till_date'],
                    ]);
                }
            }

            if (!empty($request->targets)) {
                foreach ($request->targets as $index => $item) {
                    // dd($item);

                    $currentMaxId++; // increment ID

                    DB::table('hr_appraisal_teaching_details')->insert([
                        'id' => $currentMaxId,
                        'ha_id' => $ha_id,
                        'type' => 'targets',
                        'target_title' => $item['targets_title'],
                        'target_domain' => $item['target_domain'],
                        'target_weightage' => $item['target_weightage'],
                        'target_completion' => $item['target_completion'],
                        'target_reason' => $item['reason'],
                    ]);


                }
            }

            if (!empty($request->spring_sem)) {
                foreach ($request->spring_sem as $index => $item) {
                    // dd($item);

                    $currentMaxId++; // increment ID

                    DB::table('hr_appraisal_teaching_details')->insert([
                        'id' => $currentMaxId,
                        'ha_id' => $ha_id,
                        'type' => 'spring_sem',
                        'course_code' => $item['course_code'],
                        'course_title' => $item['course_title'],
                        'cr_hrs' => $item['cr_hrs'],
                        'course_level' => $item['course_level'],
                        'no_of_students' => $item['no_of_students'],
                        'no_of_sections' => $item['no_of_sections'],
                        'no_of_lectures' => $item['no_of_lectures'],
                        'no_of_labs' => $item['no_of_labs'],
                    ]);

                }
            }

            if (!empty($request->summer_sem)) {
                foreach ($request->summer_sem as $index => $item) {
                    // dd($item);

                    $currentMaxId++; // increment ID

                    DB::table('hr_appraisal_teaching_details')->insert([
                        'id' => $currentMaxId,
                        'ha_id' => $ha_id,
                        'type' => 'summer_sem',
                        'course_code' => $item['course_code'],
                        'course_title' => $item['course_title'],
                        'cr_hrs' => $item['cr_hrs'],
                        'course_level' => $item['course_level'],
                        'no_of_students' => $item['no_of_students'],
                        'no_of_sections' => $item['no_of_sections'],
                        'no_of_lectures' => $item['no_of_lectures'],
                        'no_of_labs' => $item['no_of_labs'],
                    ]);

                }
            }

            if (!empty($request->fall_sem)) {
                foreach ($request->fall_sem as $index => $item) {
                    // dd($item);

                    $currentMaxId++; // increment ID

                    DB::table('hr_appraisal_teaching_details')->insert([
                        'id' => $currentMaxId,
                        'ha_id' => $ha_id,
                        'type' => 'fall_sem',
                        'course_code' => $item['course_code'],
                        'course_title' => $item['course_title'],
                        'cr_hrs' => $item['cr_hrs'],
                        'course_level' => $item['course_level'],
                        'no_of_students' => $item['no_of_students'],
                        'no_of_sections' => $item['no_of_sections'],
                        'no_of_lectures' => $item['no_of_lectures'],
                        'no_of_labs' => $item['no_of_labs'],
                    ]);

                }
            }

            if (!empty($request->targets_job_description)) {
                // foreach ($request->job as $index => $item) {
                // dd($item);

                $currentMaxId++; // increment ID

                DB::table('hr_appraisal_teaching_details')->insert([
                    'id' => $currentMaxId,
                    'ha_id' => $ha_id,
                    'type' => 'Job Description',
                    'targets_job_description' => $request->targets_job_description,
                ]);

                // }
            }

            $faculty_resume = null;
            $r9_file_path = null;
            $r10_file_path = null;
            $r11_file_path = null;
            $r15_file_path = null;
            $r49_file_path = null;
            $r51_file_path = null;

            if ($request->hasFile('faculty_resume')) {
                $extension = $request->file('faculty_resume')->getClientOriginalExtension();
                $file_name = 'Resume_' . $emp_id . '_' . $result . '.' . $extension;

                $faculty_resume_path = $request->file('faculty_resume')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r9_file')) {
                $extension = $request->file('r9_file')->getClientOriginalExtension();
                $file_name = 'r9_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r9_file_path = $request->file('r9_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r10_file')) {

                $extension = $request->file('r10_file')->getClientOriginalExtension();
                $file_name = 'r10_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r10_file_path = $request->file('r10_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r11_file')) {
                $extension = $request->file('r11_file')->getClientOriginalExtension();
                $file_name = 'r11_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r11_file_path = $request->file('r11_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r15_file')) {

                $extension = $request->file('r15_file')->getClientOriginalExtension();
                $file_name = 'r15_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r15_file_path = $request->file('r15_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r49_file')) {
                $extension = $request->file('r49_file')->getClientOriginalExtension();
                $file_name = 'r49_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r49_file_path = $request->file('r49_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }

            if ($request->hasFile('r51_file')) {
                $extension = $request->file('r51_file')->getClientOriginalExtension();
                $file_name = 'r51_file_' . $emp_id . '_' . $result . '.' . $extension;
                $r51_file_path = $request->file('r51_file')->storeAs(
                    'hr_appraisal_teaching',
                    $file_name
                );
            }
            DB::table('hr_appraisal_teaching_questions_details')->insert([
                'ha_id' => $ha_id,
                'faculty_resume' => $faculty_resume_path ?? null,
                'teaching_fixed_weightage' => 20,
                'teaching_adjustable_weightage' => $request->teaching_weightage,
                'research_fixed_weightage' => 10,
                'research_adjustable_weightage' => $request->research_weightage,
                'professional_services_fixed_weightage' => 10,
                'professional_services_adjustable_weightage' => $request->professional_services_weightage,
                'research_interests' => $request->research_interests,
                'research_citations_total' => $request->research_citations_total,
                'research_citation_per_article' => $request->research_citation_per_article,
                'total_journal_publications' => $request->total_journal_publications,
                'total_conference_papers' => $request->total_conference_papers,
                'total_authored_books' => $request->total_authored_books,
                'total_academic_surveys' => $request->total_academic_surveys,
                'total_no_travel_grants' => $request->total_no_travel_grants,
                'total_no_research_articles_in_progress' => $request->total_no_research_articles_in_progress,

                // R fields — just map them here
                'r' => $request->r,
                'r1' => $request->r1,
                'r1_no_reason' => $request->r1_no_reason,
                'r2' => $request->r2,
                'r2_no_reason' => $request->r2_no_reason,
                'r3' => $request->r3,
                'r3_yes_reason' => $request->r3_yes_reason,
                'r3_text_area' => $request->r3_text_area,
                'r65' => $request->r65,
                'r4' => $request->r4,
                'r4_yes_reason' => $request->r4_yes_reason,
                'r5' => $request->r5,
                'r5_yes_reason' => $request->r5_yes_reason,
                'r6' => $request->r6,
                'r6_yes_reason' => $request->r6_yes_reason,
                'r6_no_reason' => $request->r6_no_reason,
                'r7' => $request->r7,
                'r8' => $request->r8,
                'r8_yes_reason' => $request->r8_yes_reason,
                'r9' => $request->r9,
                'r9_file' => $r9_file_path,
                'r10' => $request->r10,
                'r10_file' => $r10_file_path,
                'r11' => $request->r11,
                'r11_file' => $r11_file_path,
                'r12' => $request->r12,
                'r12_no_reason' => $request->r12_no_reason,
                'r12_yes_reason' => $request->r12_yes_reason,
                'r13' => $request->r13,
                'r13_yes_reason' => $request->r13_yes_reason,
                'r14' => $request->r14,
                'r14_yes_reason' => $request->r14_yes_reason,
                'r15' => $request->r15,
                'r15_file' => $r15_file_path,
                'r16' => $request->r16,
                'r17' => $request->r17,
                'r18' => $request->r18,
                'r18_yes_reason' => $request->r18_yes_reason,
                'r20' => $request->r20,
                'r20_yes_reason' => $request->r20_yes_reason,
                'r21' => $request->r21,
                'r21_yes_reason' => $request->r21_yes_reason,
                'r22' => $request->r22,
                'r22_yes_reason' => $request->r22_yes_reason,
                'r23' => $request->r23,
                'r23_yes_reason' => $request->r23_yes_reason,
                'r23_status_text' => $request->r23_status_text,
                'r24' => $request->r24,
                'r24_yes_reason' => $request->r24_yes_reason,
                'r25' => $request->r25,
                'r25_yes_reason' => $request->r25_yes_reason,
                'r26' => $request->r26,
                'r26_yes_reason' => $request->r26_yes_reason,
                'r27' => $request->r27,
                'r27_yes_reason' => $request->r27_yes_reason,
                'r28' => $request->r28,
                'r29' => $request->r29,
                'r29_yes_reason' => $request->r29_yes_reason,
                'r30' => $request->r30,
                'r30_yes_reason' => $request->r30_yes_reason,
                'r31' => $request->r31,
                'r31_yes_reason' => $request->r31_yes_reason,
                'r32' => $request->r32,
                'r33' => $request->r33,
                'r34' => $request->r34,
                'r34_yes_reason' => $request->r34_yes_reason,
                'r35' => $request->r35,
                'r35_yes_reason' => $request->r35_yes_reason,
                'r36' => $request->r36,
                'r36_yes_reason' => $request->r36_yes_reason,
                'r37' => $request->r37,
                'r37_yes_reason' => $request->r37_yes_reason,
                'r38' => $request->r38,
                'r38_yes_reason' => $request->r38_yes_reason,
                'r39' => $request->r39,
                'r39_no_reason' => $request->r39_no_reason,
                'r40' => $request->r40,
                'r40_yes_reason' => $request->r40_yes_reason,
                'r41' => $request->r41,
                'r41_yes_reason' => $request->r41_yes_reason,
                'r42' => $request->r42,
                'r42_yes_reason' => $request->r42_yes_reason,
                'r43' => $request->r43,
                'r43_yes_reason' => $request->r43_yes_reason,
                'r44' => $request->r44,
                'r44_yes_reason' => $request->r44_yes_reason,
                'r45' => $request->r45,
                'r45_yes_reason' => $request->r45_yes_reason,
                'r46' => $request->r46,
                'r46_yes_reason' => $request->r46_yes_reason,
                'r47' => $request->r47,
                'r47_yes_reason' => $request->r47_yes_reason,
                'r48' => $request->r48,
                'r48_conferences' => $request->r48_conferences,
                'r48_symposia' => $request->r48_symposia,
                'r48_seminars' => $request->r48_seminars,
                'r48_workshops' => $request->r48_workshops,
                'r48_exhibitions' => $request->r48_exhibitions,
                'r49' => $request->r49,
                'r49_file' => $r49_file_path,
                'r50' => $request->r50,
                'r50_yes_reason' => $request->r50_yes_reason,
                'r51' => $request->r51,
                'r51_file' => $r51_file_path,
                'r52' => $request->r52,
                'r52_yes_reason' => $request->r52_yes_reason,
                'r53' => $request->r53,
                'r53_yes_reason' => $request->r53_yes_reason,
                'r54' => $request->r54,
                'r54_yes_reason' => $request->r54_yes_reason,
                'r55' => $request->r55,
                'r55_yes_reason' => $request->r55_yes_reason,
                'r56' => $request->r56,
                'r56_yes_reason' => $request->r56_yes_reason,
                'r57' => $request->r57,
                'r57_yes_reason' => $request->r57_yes_reason,
                'r58' => $request->r58,
                'r58_yes_reason' => $request->r58_yes_reason,
                'created_at' => now(),
                'updated_at' => now()

            ]);

            DB::commit();
            return redirect('/appraisal/list')->with('success', 'Appraisal submitted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your request: ' . $e->getMessage());
        }
    }

    public function hodteamAppraisalList()
    {

        // dd($app->emp_id);
        $userprofile = request()->session()->get('userinfo');
        // $list = DB::table('hr_appraisal_hierarchy')
        //     ->join('hr_appraisals', 'hr_appraisal_hierarchy.emp_id', '=', 'hr_appraisals.emp_id')
        //     ->where('hr_appraisal_hierarchy.level_emp_id', '=', 1005090) // Assuming 1002449 is the HOD's emp_id
        //     // ->where('hr_appraisal_hierarchy.level_no', '=', 1)
        //     ->select('hr_appraisals.*', 'hr_appraisal_hierarchy.level_no', 'hr_appraisal_hierarchy.level_status') // added here
        //     ->get();
        $list = DB::table('hr_appraisal_hierarchy as hah')
            ->join('hr_appraisals as ha', 'hah.emp_id', '=', 'ha.emp_id')
            ->where('hah.level_emp_id', '=', $userprofile->emp_id)
            ->where(function ($query) {
                $query->where('hah.level_no', '=', 1)
                    ->orWhere(function ($subquery) {
                        $subquery->where('hah.level_no', '!=', 1)
                            ->whereExists(function ($exists) {
                                $exists->select(DB::raw(1))
                                    ->from('hr_appraisal_hierarchy as sub_hah')
                                    ->whereRaw('sub_hah.emp_id = hah.emp_id')
                                    ->whereRaw('sub_hah.level_no = hah.level_no - 1')
                                    ->where('sub_hah.level_status', '=', 'completed');
                            });
                    });
            })
            ->select('ha.*', 'hah.level_no', 'hah.level_status')
            ->get();
        // dd($list);

        return view("hr_appraisal.hod_team_filled_list", compact('list'));
    }

    public function hodAppraisal(Request $request, $id)
    {

        $appraisal_emp = DB::table('hr_appraisals')
            ->where('hr_appraisals.id', '=', $id)
            ->first();

        $userprofile = $request->session()->get('userinfo');
        return view('hr_appraisal.hr_hod_appraisal', ['userprofile' => $userprofile, 'appraisal_emp' => $appraisal_emp]);
    }

    public function AppraisalReview(Request $request, $id)
    {
        // $userprofile = request()->session()->get('userinfo');

        $appraisal_emp = DB::table('hr_appraisals')
            ->where('hr_appraisals.id', '=', $id)
            ->first();
        // dd($appraisal_emp);
        $hod_filled_data = DB::table('hod_emp_evaluation')
            ->where('ha_id', '=', $id)
            ->first();

        $userprofile = request()->session()->get('userinfo');

        return view("hr_appraisal.hr_appraisal_review", ['userprofile' => $userprofile, 'hod_filled_data' => $hod_filled_data, 'appraisal_emp' => $appraisal_emp]);
    }

    public function level2AppraisalPost(Request $request)
    {
        // dd($request->all());
        try {
            DB::beginTransaction();
            $userprofile = $request->session()->get('userinfo');

            $existing = DB::table('hr_appraisals_level2_emp_evaluation')->where('ha_id', $request->ha_id)->first();

            if ($existing) {
                return redirect('/hod/team/appraisal/list')->with('error', 'You have already submitted.');
            }
            DB::table('hr_appraisals_level2_emp_evaluation')->insert([
                'ha_id' => $request->ha_id,
                'grand_totals' => $request->updated_grand_totals,
                'out_of' => 125,
                'normalized_scores' => $request->updated_normalized_score,
                'performance_grade' => $request->updated_performance_grade,
                'reporting_authority' => $request->reporting_authority,
                'reporting_authority_id' => $request->reporting_authority_id,
                'reporting_authority_desig' => $request->reporting_authority_desig,
                'sub_date' => $request->sub_date,
                'level_comments' => $request->level2_comment,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $app_id = DB::table('hr_appraisals')
                ->where('id', $request->ha_id)
                ->first();

            DB::table('hr_appraisal_hierarchy')
                ->where('emp_id', $app_id->emp_id)
                ->where('level_no', 2)
                ->update([
                    'level_status' => 'reviewed',
                    'updated_at' => now(),
                ]);
            DB::commit();
            return redirect('/hod/team/appraisal/list')->with('success', 'Appraisal submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your request: ' . $e->getMessage());
        }
    }

    public function hodAppraisalPost(Request $request)
    {
        $input = $request->all();
        // dd($request->all());
        try {
            DB::beginTransaction();
            $userprofile = $request->session()->get('userinfo');

            $existing = DB::table('hod_emp_evaluation')->where('ha_id', $request->ha_id)->first();

            if ($existing) {
                return redirect('/hod/team/appraisal/list')->with('error', 'An appraisal for this employee has already been submitted.');
            }


            $questions = [];
            for ($i = 1; $i <= 25; $i++) {
                $questions["q$i"] = $request->input("q$i");
            }

            // Prepare agreed targets as JSON if array, or null
            $agreedTargets = $request->has('agreed_targets') ? json_encode($request->agreed_targets) : null;
            // dd($questions, $agreedTargets);
            // Now, insert the data using DB query builder
            DB::table('hod_emp_evaluation')->insert(array_merge([
                'ha_id' => $request->ha_id,
                'grand_totals' => $request->grand_totals,
                'out_of' => $request->out_of,
                'normalized_scores' => $request->normalized_scores,
                'personality_traits' => $request->personality_traits,
                'performance_pen_picture' => $request->performance_pen_picture,
                'agreed_targets' => $agreedTargets,
                'performance_grade' => $request->performance_grade,
                'promotion_criteria' => $request->promotion_criteria,
                'recommendations_for' => $request->recommendations_for,
                'reporting_authority' => $request->reporting_authority,
                'reporting_authority_id' => $request->reporting_authority_id,
                'reporting_authority_desig' => $request->reporting_authority_desig,
                'sub_date' => $request->emp_date,
                'created_at' => now(),
                'updated_at' => now(),
            ], $questions));
            $app_id = DB::table('hr_appraisals')
                ->where('id', $request->ha_id)
                ->first();

            DB::table('hr_appraisals')
                ->where('id', $request->ha_id)
                ->update([
                    'status' => 'hod evaluated',
                    'updated_at' => now(),
                ]);

            DB::table('hr_appraisal_hierarchy')
                ->where('emp_id', $app_id->emp_id)
                ->where('level_no', 1)
                ->update([
                    'level_status' => 'completed',
                    'updated_at' => now(),
                ]);
            DB::commit();
            return redirect('/hod/team/appraisal/list')->with('success', 'Appraisal submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your request: ' . $e->getMessage());
        }
        // return view('hr_appraisal.hr_hod_appraisal', ['userprofile' => $userprofile]);
        // return view("hr_appraisal.hod_team_filled_list");
    }

    public function AppraisalPrint($id)
    {

        $emp_data = DB::table('hr_appraisals')->where('id', $id)->first();
        $training = DB::table('hr_appraisal_details')
            ->where('ha_id', $id)
            ->where('type', 'training')
            ->get();
        $target = DB::table('hr_appraisal_details')
            ->where('ha_id', $id)
            ->where('type', 'targets')
            ->get();
        $job = DB::table('hr_appraisal_details')
            ->where('ha_id', $id)
            ->where('type', 'Job Description')
            ->get();
        $future_job = DB::table('hr_appraisal_details')
            ->where('ha_id', $id)
            ->where('type', 'future Job Description')
            ->get();
        $future_targets = DB::table('hr_appraisal_details')
            ->where('ha_id', $id)
            ->where('type', 'future targets')
            ->get();
        $data = [
            'emp' => $emp_data,
            'training' => $training,
            'target' => $target,
            'future_targets' => $future_targets,

            'job' => $job,
            'future_job' => $future_job
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('hr_appraisal.template.non-teaching-print', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('hr-appraisal.pdf');
    }

    public function AppraisalTeachingPrint($id)
    {

        $emp_data = DB::table('hr_appraisals')->where('id', $id)->first();

        $questions_details = DB::table('hr_appraisal_teaching_questions_details')
            ->where('ha_id', $id)
            ->first();
        $training = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'training')
            ->get();
        $target = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'targets')
            ->get();
        $job = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'Job Description')
            ->get();
        $spring_sem = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'spring_sem')
            ->get();
        $summer_sem = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'summer_sem')
            ->get();
        $fall_sem = DB::table('hr_appraisal_teaching_details')
            ->where('ha_id', $id)
            ->where('type', 'fall_sem')
            ->get();
        $data = [
            'emp' => $emp_data,
            'training' => $training,
            'target' => $target,
            'job' => $job,
            'spring_sem' => $spring_sem,
            'summer_sem' => $summer_sem,
            'fall_sem' => $fall_sem,
            'questions_details' => $questions_details
        ];
        // dd($data);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('hr_appraisal.template.teaching-print', $data)->setPaper('a4', 'potrait');

        return $pdf->stream(($emp_data->emp_id ?? 'employee') . '-hr-appraisal.pdf');
    }

    public function Level1_EvaluationPrint($id)
    {
        $emp_data = DB::table('hr_appraisals')->where('id', $id)->first();
        $appraisal_emp = DB::table('hr_appraisals')
            ->where('hr_appraisals.id', '=', $id)
            ->first();
        // dd($appraisal_emp);
        $hod_filled_data = DB::table('hod_emp_evaluation')
            ->where('ha_id', '=', $id)
            ->first();

        $userprofile = request()->session()->get('userinfo');
        $data = [
            'emp' => $emp_data,
            'appraisal_emp' => $appraisal_emp,
            'hod_filled_data' => $hod_filled_data,
            'userprofile' => $userprofile,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('hr_appraisal.template.level-1-evaluation-print', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('hr-appraisal-level-1-evaluation.pdf');
    }

    public function Level2_EvaluationPrint($id)
    {
        // dd($id);
        $emp_data = DB::table('hr_appraisals')->where('id', $id)->first();
        $appraisal_emp = DB::table('hr_appraisals')
            ->where('hr_appraisals.id', '=', $id)
            ->first();
        // dd($appraisal_emp);
        $hod_filled_data = DB::table('hod_emp_evaluation')
            ->where('ha_id', '=', $id)
            ->first();
        $level2_filled_data = DB::table('HR_APPRAISALS_LEVEL2_EMP_EVALUATION')
            ->where('ha_id', '=', $id)
            ->first();
        // dd($level2_filled_data);
        $userprofile = request()->session()->get('userinfo');
        $data = [
            'emp' => $emp_data,
            'appraisal_emp' => $appraisal_emp,
            'hod_filled_data' => $hod_filled_data,
            'level2_filled_data' => $level2_filled_data,
            'userprofile' => $userprofile,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('hr_appraisal.template.level-2-evaluation-print', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('hr-appraisal-level-2-evaluation.pdf');
    }

    public function superiorRatings(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        return view('hr_appraisal.next_superiors', ['userprofile' => $userprofile]);
    }

    public function instructionsFillingPar(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        return view('hr_appraisal.teaching_instructions_par', ['userprofile' => $userprofile]);
    }

    public function teachinHodAppraisal(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        return view('hr_appraisal.teaching_hod_appraisal', ['userprofile' => $userprofile]);
    }

    public function teachingSuperiorRatings(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        return view('hr_appraisal.teaching_next_superiors', ['userprofile' => $userprofile]);
    }

    public function hrAppraisalListing(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        // $list = DB::table('hr_appraisal_hierarchy as hah')
        //     ->join('hr_appraisals as ha', 'hah.emp_id', '=', 'ha.emp_id')
        //     ->whereNotExists(function ($subquery) {
        //         $subquery->select(DB::raw(1))
        //             ->from('hr_appraisal_hierarchy as pending_hah')
        //             ->whereRaw('pending_hah.emp_id = hah.emp_id')
        //             ->where(function ($condition) {
        //                 $condition->where(function ($q) {
        //                     $q->where('pending_hah.level_no', '=', 1)
        //                         ->where('pending_hah.level_status', '!=', 'completed');
        //                 })
        //                     ->orWhere(function ($q) {
        //                         $q->where('pending_hah.level_no', '=', 2)
        //                             ->where('pending_hah.level_status', '!=', 'reviewed');
        //                     });
        //             });
        //     })
        //     ->select('ha.*')
        //     ->distinct()   // ✅ this ensures unique appraisals per emp_id
        //     ->get();


        //     $completedEmpIds = DB::table('hr_appraisal_hierarchy')
        //         ->select('emp_id')
        //         ->groupBy('emp_id')
        //         ->havingRaw("
        //     SUM(CASE WHEN level_no = 1 AND level_status = 'completed' THEN 1 ELSE 0 END) = 
        //     SUM(CASE WHEN level_no = 1 THEN 1 ELSE 0 END)
        //     AND
        //     SUM(CASE WHEN level_no = 2 AND level_status = 'reviewed' THEN 1 ELSE 0 END) = 
        //     SUM(CASE WHEN level_no = 2 THEN 1 ELSE 0 END)
        // ")
        //         ->pluck('emp_id');

        //     $list = DB::table('hr_appraisals')
        //         ->whereIn('emp_id', $completedEmpIds)
        //         ->get();


        //     $completedEmpIds = DB::table('hr_appraisal_hierarchy')
        //         ->select('emp_id')
        //         ->groupBy('emp_id')
        //         ->havingRaw("
        //     SUM(CASE WHEN level_no = 1 AND level_status = 'completed' THEN 1 ELSE 0 END) = 
        //     SUM(CASE WHEN level_no = 1 THEN 1 ELSE 0 END)
        //     AND
        //     SUM(CASE WHEN level_no = 2 AND level_status = 'reviewed' THEN 1 ELSE 0 END) = 
        //     SUM(CASE WHEN level_no = 2 THEN 1 ELSE 0 END)
        // ")
        //         ->pluck('emp_id');

        //     $list = DB::table('hr_appraisals as ha')
        //         ->leftJoin('hod_emp_evaluation as he', 'ha.id', '=', 'he.ha_id')
        //         ->leftJoin('HR_APPRAISALS_LEVEL2_EMP_EVALUATION as hel2', 'ha.id', '=', 'hel2.ha_id')
        //         ->whereIn('ha.emp_id', $completedEmpIds)
        //         ->select(
        //             'ha.*',
        //             DB::raw('he.reporting_authority as level_1_reporting_authority'),
        //             DB::raw('he.reporting_authority_id as level_1_reporting_authority_id'),
        //             DB::raw('he.NORMALIZED_SCORES as level_1_NORMALIZED_SCORES'),
        //             DB::raw('he.SUB_DATE as level_1_SUB_DATE'),
        //             DB::raw('hel2.NORMALIZED_SCORES as level_2_NORMALIZED_SCORES'),
        //             DB::raw('hel2.reporting_authority as level_2_reporting_authority'),
        //             DB::raw('hel2.reporting_authority_id as level_2_reporting_authority_id'),
        //             DB::raw('hel2.SUB_DATE as level_2_SUB_DATE')
        //         )
        //         ->get();


        $completedEmpIds = DB::table('hr_appraisal_hierarchy')
            ->select('emp_id')
            ->groupBy('emp_id')
            ->havingRaw("
        SUM(CASE WHEN level_no = 1 AND level_status = 'completed' THEN 1 ELSE 0 END) = 
        SUM(CASE WHEN level_no = 1 THEN 1 ELSE 0 END)
        AND
        SUM(CASE WHEN level_no = 2 AND level_status = 'reviewed' THEN 1 ELSE 0 END) = 
        SUM(CASE WHEN level_no = 2 THEN 1 ELSE 0 END)
    ")
            ->pluck('emp_id');

        $list = DB::table('hr_appraisals as ha')
            ->leftJoin('hod_emp_evaluation as he', 'ha.id', '=', 'he.ha_id')
            ->leftJoin('HR_APPRAISALS_LEVEL2_EMP_EVALUATION as hel2', 'ha.id', '=', 'hel2.ha_id')
            ->leftJoin('employees as e', 'ha.emp_id', '=', 'e.emp_id')
            ->leftJoin('faculties as f', 'e.faculty_id', '=', 'f.faculty_id')
            ->whereIn('ha.emp_id', $completedEmpIds)
            ->select(
                'ha.*',
                DB::raw('f.faculty_short_name as faculty_short_name'),
                DB::raw('he.reporting_authority as level_1_reporting_authority'),
                DB::raw('he.reporting_authority_id as level_1_reporting_authority_id'),
                DB::raw('he.NORMALIZED_SCORES as level_1_NORMALIZED_SCORES'),
                DB::raw('he.SUB_DATE as level_1_SUB_DATE'),
                DB::raw('hel2.NORMALIZED_SCORES as level_2_NORMALIZED_SCORES'),
                DB::raw('hel2.reporting_authority as level_2_reporting_authority'),
                DB::raw('hel2.reporting_authority_id as level_2_reporting_authority_id'),
                DB::raw('hel2.SUB_DATE as level_2_SUB_DATE'),
            )
            ->get();


        // dd($list);

        return view("hr_appraisal.hr_appraisal_hrListing", ['userprofile' => $userprofile, 'list' => $list]);
    }
}
