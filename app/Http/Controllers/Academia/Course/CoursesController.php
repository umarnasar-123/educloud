<?php

namespace App\Http\Controllers\Academia\Course;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CoursesController extends Controller
{
    public function coursesList(Request $request){
                $userprofile = $request->session()->get('userinfo');
                $emp_id=$userprofile->emp_id;
//                $course=DB::select('select ROWIDTOCHAR(a.ROWID) as ID,a.COURSE_ID,
//                COURSE_CODE,
//                total_marks,
//                "COURSE_TITLE",
//                (select nvl(faculty_short_name,faculty) from faculties where faculty_id=a.faculty_id) as Faculty,
//                (select nvl(prerequisite_course_id) from COURSE_PREREQUISITE where course_id=a.COURSE_ID) as prereq_id,
//                "CREDIT_HRS",
//                "CONTACT_HRS",
//                "COURSE_TYPE",
//                without_fee_course,
//                dbms_lob.substr("COURSE_DESCRIPTION",4000,1) "COURSE_DESCRIPTION",
//                "COURSE_STATUS"
//                FROM courses a
//                where faculty_id in (select faculty_id from table(populate_faculties('.$emp_id.')))
//                or faculty_id is null
//                order by a.course_id desc');
        $course = DB::table('courses as a')
            ->selectRaw('ROWIDTOCHAR(a.ROWID) as ID, a.COURSE_ID, COURSE_CODE, total_marks, "COURSE_TITLE", ' .
                '(select nvl(faculty_short_name, faculty) from faculties where faculty_id = a.faculty_id) as Faculty, ' .
                '(select MAX(prerequisite_course_id) from COURSE_PREREQUISITE where course_id = a.COURSE_ID) as prereq_id, ' .
                '"CREDIT_HRS", "CONTACT_HRS", "COURSE_TYPE", without_fee_course, ' .
                'dbms_lob.substr("COURSE_DESCRIPTION", 4000, 1) as "COURSE_DESCRIPTION", "COURSE_STATUS"')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'a.faculty_id')
            ->whereIn('a.faculty_id', function ($query) use ($emp_id) {
                $query->select('faculty_id')->fromRaw('table(populate_faculties(?))', [$emp_id]);
            })
            ->orWhereNull('a.faculty_id')
            ->orderByDesc('a.course_id','desc')
            ->get();



//        $userId = $app_user; // Replace this with the actual value of :app_user
//dd($course);

// Now, $results contains the query results.

// Now, $results contains the query results.
//        dd($course);
        return view("academia.courses.courses_list")->with(['course'=>$course]);
    }

    public function coursesCreate(Request  $request){

        $userprofile = $request->session()->get('userinfo');
        $emp_id=$userprofile->emp_id;
        $faculty=DB::select("select faculty,faculty_id
from faculties
 where faculty_id in (select faculty_id from table(populate_faculties('".$emp_id."')))");

        return view("academia.courses.create_course")->with(['faculty'=>$faculty]);

    }

    public function coursesCreatePost(Request $request){

        $input=$request->all();
//        dd($request);

        $last_id = DB::table('courses')->latest('course_id')->value('course_id');
        // dd($last_id);

        $next_id = $last_id +1;
//        dd($next_id);

        $values = array(
            "course_id" => $next_id,
          "course_code" =>$request->course_code,
          "course_title" =>$request->course_title,
          "thy_or_lab" =>$request->thy_or_lab,
          "course_type" =>$request->course_type,
          "without_fee_course" =>$request->without_fee_course,
          "credit_hrs" =>$request->credit_hrs,
          "contact_hrs" =>$request->contact_hrs,
          "total_marks" =>$request->tot_marks,
          "parent_id" =>$request->parent_id,
//          "parent_title" =>$request->parent_title,
          "faculty_id" =>$request->faculty_id,
        );
      $data =   DB::table('courses')->insert($values);
      return redirect()->route('courses-list')->with('message', 'Course Created Successfully');
    }

    public function deleteCourses(Request $request,$id){
//        dd($request,$id);
        $delete = DB::table('courses')->where('course_id', $id)->delete();
//dd($delete);
        return redirect()->route('courses-list')->with('message', 'Course deleted Successfully');
    }
    public function coursesEdit($id) {

        $userprofile = Auth::user();
//        dd($userprofile->emp_id);
        $emp_id=$userprofile->emp_id;
        $faculty=DB::select("select faculty,faculty_id
            from faculties
             where faculty_id in (select faculty_id from table(populate_faculties('".$emp_id."')))");

        $course=DB::table('courses')->where('course_id', '=', $id)->first();

        $course_pre_req=DB::table('course_prerequisite as cp')
            ->leftJoin('courses as c', 'c.course_id', '=', 'cp.course_id')
            ->select('cp.*')
            ->where('cp.course_id', '=', $id)
            ->pluck('prerequisite_course_id');

        $course_reflect_in = DB::select("select a.course_id,
(select class_code from main_class_codes where class_code_id=b.class_code_id) as Batch,
(select semester_name from semesters where semester_id=(select max(semester_id) from class_code_Semester_courses where class_code_id=b.class_code_id and course_id=a.course_id)) as In_Batch_Plan_Semester,
(select semester_id from main_class_codes where class_code_id=b.class_code_id) as Batch_Semester_id,
(select semester_name from semesters where semester_id=(select semester_id from main_class_codes where class_code_id=b.class_code_id)) as Batch_Curent_Semester
from courses a,class_code_semester_courses b
where a.course_id=b.course_id
and  a.course_id=$id
order by Batch_semester_id");
//dd($course_reflect_in);
        $all_pre_courses=DB::table('courses')->whereIn('course_id',  $course_pre_req)
            ->select('course_id', 'course_code','course_title')->get();
//dd($all_pre_courses);
        $course_learning_outcomes = DB::select("
                                        select
                                        ROWIDTOCHAR(ROWID) as row_id,
                                        COURSE_ID,
                                        CO_ID,
                                        CO_DESCRIPTION
                                        from COURSE_OUTCOMES a
                                        where course_id=$id
                                        order by to_number(substr(co_id,instr(co_id,'-')+1))");

        $co_to_po_mapping = DB::select("select ROWIDTOCHAR(ROWID) as row_id,course_id,co_id,co_Description,
PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID
from course_outcomes
where  course_id=$id
order by to_number(substr(co_id,instr(co_id,'-')+1))");
        $course_outline = DB::table('COURSE_OUTLINE')->where('course_id', '=', $id)->orderBy('week_no', 'asc')->get();
//        dd($course_outline);

//        dd($all_pre_courses);
    
        return view("academia.courses.edit_course")->with(['course'=>$course, 'faculty'=>$faculty,'all_pre_courses' =>$all_pre_courses, 'course_reflect_in'=>$course_reflect_in, 'course_learning_outcomes' =>$course_learning_outcomes, 'co_to_po_mapping'=>$co_to_po_mapping, 'course_outline'=>$course_outline]);

    }
    public function deletePreReq(Request $request){
//        dd($request);
        $delete = DB::table('COURSE_PREREQUISITE')->where('prerequisite_course_id', $request->course_id)->delete();
//dd($delete);
        return redirect()->back()->with('success','Deleted Successfully');
    }

    public function updatePo(Request $request) {
//        dd($request);

        $data = DB::table('COURSE_OUTCOMES')->limit(1)
            ->where('ROWID', '=', $request->row_id)
            ->update([$request->name=>$request->val]);

            return response()->json($data);
    }

    public function updateCourseObjective(Request $request) {
//        dd($request);
        $values = array(
            "course_objectives" =>$request->course_objectives,
            "course_topics" =>$request->course_topics,
            "delivery_methods" =>$request->delivery_methods,
            "assessment_methods" =>$request->assessment_methods,
            "recomended_books" =>$request->recomended_books,
        );
        $data =   DB::table('courses')
            ->where('course_id', '=', $request->course_id)
            ->limit(1)
            ->update($values);
        return redirect()->back()->with('success', 'PreReq Added Successfully');


    }

    public function coursesEditPost($id, Request $request) {

//        dd($id, $request);

        $values = array(
            "course_code" =>$request->course_code,
            "course_title" =>$request->course_title,
            "thy_or_lab" =>$request->thy_or_lab,
            "course_type" =>$request->course_type,
            "without_fee_course" =>$request->without_fee_course,
            "credit_hrs" =>$request->credit_hrs,
            "contact_hrs" =>$request->contact_hrs,
            "total_marks" =>$request->tot_marks,
            "parent_id" =>$request->parent_id,
//          "parent_title" =>$request->parent_title,
            "faculty_id" =>$request->faculty_id,
        );
        $data =   DB::table('courses')
            ->where('course_id', '=', $id)
            ->limit(1)
            ->update($values);

//        dd($course);
        return redirect()->route('courses-list')->with('success', 'Course Edit Successfully');

    }


    public function coursesAddPreReq(Request $request) {
//        dd($request);

        $values = array(
            "course_id" => $request->course_id,
            "prerequisite_course_id" =>$request->prerequisite_course_id,
        );
        $data =   DB::table('COURSE_PREREQUISITE')->insert($values);
        return redirect()->back()->with('success', 'PreReq Added Successfully');
    }

    public function createOutcome(Request $request) {
//        dd($request);

        $data = array(
            'course_id' => $request->course_id,
            'CO_ID' => $request->CO_ID,
            'CO_DESCRIPTION' => $request->CO_DESCRIPTION,
        );
        $status = DB::table('COURSE_OUTCOMES')->insert($data);
        return redirect()->back();
    }

    public function updateOutcome(Request $request) {
//        dd($request);

        $data = array(
            'CO_ID' => $request->CO_ID,
            'CO_DESCRIPTION' => $request->CO_DESCRIPTION,
        );
        $status = DB::table('COURSE_OUTCOMES')
            ->limit(1)
            ->where('ROWID', '=', $request->row_id)
            ->update($data);
        return redirect()->back();
    }


    public function coursesCreateSuggestPost(Request $request){
        $input=$request->all();
        //dd($input['keyword']);
        $result1="";
        $result=DB::select("select course_title from courses where course_title like '%".ucfirst($input['keyword'])."%'  fetch first 50 rows only");
//dd($result);
        if (! empty($result)) {

          $result1 ='<ul id="country-list">';

                foreach ($result as $country) {

                   $result1 .='  <li onClick="selectCountry(\''. $country->course_title .'\');">';
                    $result1 .=  $country->course_title ;
                    $result1 .='  </li>';

                } // end for

            $result1 .=' </ul>';

        } // end if not empty

        return $result1;
    }
}
