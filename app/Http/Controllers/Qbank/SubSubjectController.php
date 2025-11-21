<?php

namespace App\Http\Controllers\Qbank;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubSubjectController extends Controller
{
    public function index()
    {
        $data = DB::table('qb_sub_subjects')
            ->leftJoin('courses', 'courses.course_id', '=', 'qb_sub_subjects.subject_id')
            ->get();
        //        dd($data);
        return view('qbank.sub_subjects.sub_subjects_list', ['data' => $data]);
    }

    public function create()
    {
        $course_offering = DB::table('COURSE_OFFERING_DETAIL')
            ->leftJoin('courses', 'courses.course_id', '=', 'COURSE_OFFERING_DETAIL.course_id')
            ->where('COURSE_OFFERING_DETAIL.emp_id', '!=', null)
            ->distinct('COURSE_OFFERING_DETAIL.course_id')
            ->select('courses.course_id', 'courses.course_title')
            ->get();
        //        dd($course_offering);
        return view('qbank.sub_subjects.create_sub_subject', ['course_offering' => $course_offering]);
    }

    public function store(Request $request)
    {

        //        dd($request);


        $last_record = DB::table('qb_sub_subjects')->orderByDesc('id')->first();
        //        $last_record === null ? $last_record = 1 : ++$last_record->id;

        $values = array(
            "id" => ++$last_record->id,
            "sub_subject_name" => $request->sub_subject_name,
            "subject_id" => $request->subject_id,
            "created_at" => Carbon::now()
        );
        $data = DB::table('qb_sub_subjects')
            ->insert($values);
        return redirect()->route('sub-subjects-list')->with('success', 'Sub Subject Created Successfully');
    }

    public function edit($id)
    {
        $course_offering = DB::table('COURSE_OFFERING_DETAIL')
            ->leftJoin('courses', 'courses.course_id', '=', 'COURSE_OFFERING_DETAIL.course_id')
            ->where('COURSE_OFFERING_DETAIL.emp_id', '!=', null)
            ->distinct('COURSE_OFFERING_DETAIL.course_id')
            ->select('courses.course_id', 'courses.course_title')
            ->get();
        $data = DB::table('qb_sub_subjects')
            ->where('id', '=', $id)
            ->first();
        //        dd($data);
        return view('qbank.sub_subjects.edit_sub_subject', ['data' => $data, 'course_offering' => $course_offering]);
    }

    public function update(Request $request, $id)
    {
        $values = array(
            "sub_subject_name" => $request->sub_subject_name,
            "subject_id" => $request->subject_id,
            "created_at" => Carbon::now()
        );
        $data = DB::table('qb_sub_subjects')
            ->limit(1)
            ->where('id', '=', $id)
            ->update($values);
        return redirect()->route('sub-subjects-list')->with('success', 'Sub Subject Updated Successfully');
    }
}
