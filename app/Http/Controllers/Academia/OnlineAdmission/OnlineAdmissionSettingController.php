<?php

namespace App\Http\Controllers\Academia\OnlineAdmission;

use App\Http\Controllers\Controller;
//use http\Env\Request;
use App\Models\Academia\InquiryAcademicDetail;
use App\Models\College\ClgStdEduDoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Academia\AdmissionInquiryOfferType;
use App\Models\Academia\ProgramEligibilityCrieteria;
use App\Models\Academia\AdmissionGuideline;
use App\Models\Academia\AdmissionInquiryContact;
use App\Models\Academia\TestDateAndTiming;
use App\Models\Academia\AdmissionInquiryProgram;


class OnlineAdmissionSettingController extends Controller
{
    /////////////////////////Add New Offer Type////////////////////////////////////////
    public function onlineAdmissionIn(Request $request){
//        dd($request);
        $data=DB::select("select
        SNO,
        OFFER_TYPE
        from ADMISSION_INQUIRY_OFFER_TYPE");
//        dd($data);
        $offer_type=DB::select("select year a,year b
        from offer_types
        order by to_number(substr(year,-4)) desc,sno");
//        dd($offer_type);
        return view('academia.onlineadmission.online_admission_settings.online_admission_in',compact('data','offer_type'));
    }
    public function storeNewAdmissionOfferType(Request $request){
//        dd($request);
        foreach ($request['student_detail'] as $key => $value) {
            // dd($s_dob);

            $academic_details = AdmissionInquiryOfferType::create(
                [

                    'sno' => $value['s_no'],
                    'offer_type' => $value['offer_type'],
                ]
            );
        }
        return redirect()->back()->with('success','Added Succesfully New offer Type');
    }
//    *********************pROGRAM ELIGIBILITY CRITERIA********************************************************
public function programEligibilityView(Request $request){
//        dd($request);
        $faculty=DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from programs where program_id in (select program_id from admission_inquiry_programs))
        order by faculty_id");
//        dd($faculty);
    $program_type=DB::select("select distinct(program_type) from programs where faculty_id='".$request->offer_type."'");
//    dd($program_type->program_type);
    $subject=DB::select("select sub_name,sub_id
    from emp_qualification_subject where sub_id not in ('153')
    order by upper(sub_name)");
    $eligibility_list=[];
    $qualifications1=[];
        return view('academia.onlineadmission.online_admission_settings.program_eligibility_criteria',compact('faculty','eligibility_list','qualifications1'
        ,'subject','program_type'));

}
public function programEligibilityList(Request $request){
//        dd($request);
    $faculty_id=$request->input('offer_type');
//    dd($faculty_id);
        $faculty=DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from programs where program_id in (select program_id from admission_inquiry_programs))
        order by faculty_id");
//        dd($faculty);
        $eligibility_list=DB::select("select a.program_id,a.program_name,a.program_type,
        listagg (c.qualification||' ('||d.sub_name||') '||b.minimum_per||'%', ',\n ') WITHIN GROUP(ORDER BY b.sno,c.qualification_id,d.sub_id) Criteria,
        'Add/Edit' as Add_Edit
        from programs a,program_eligibility_crieteria b,emp_qualification c,emp_qualification_subject d
        where a.program_id=b.program_id(+)
        and b.qualification_id=c.qualification_id(+)
        and b.sub_id=d.sub_id(+)
        and a.program_id in (select program_id from programs where faculty_id='".$request->offer_type."')
        and a.program_id in (select program_id from admission_inquiry_programs)
        group by a.program_id,a.program_name,a.program_type");
//        dd($eligibility_list);
//    $program_type=DB::select("select distinct(program_type) from programs where faculty_id='".$request->offer_type."'");
//    dd($program_type->program_type);
    $subject=DB::select("select sub_name,sub_id
    from emp_qualification_subject where sub_id not in ('153')
    order by upper(sub_name)");
    $qualifications1=DB::select("select qualification,qualification_id
    from emp_qualification
    order by upper(qualification)");
    $program_type=DB::select("select distinct(b.program_type)
    from admission_inquiry_programs a
    inner join programs b on
    a.program_id=b.program_id
    where b.faculty_id='".$faculty_id."'
    ");
//    dd($program_type);
    return view('academia.onlineadmission.online_admission_settings.program_eligibility_criteria',compact('faculty_id','faculty','eligibility_list'
   ,'subject','program_type','qualifications1'));


}
public function programEligibilityEdit(Request $request){
//        dd($request);
        foreach ($request['student_detail'] as $key => $value)
            $add_edit_eligibility=ProgramEligibilityCrieteria::updateOrCreate([
                'sno' => $value['sno'],
                'program_id' => $request->program_id,
                'qualification_id' => $value['qualifications'],
                'sub_id' => $value['subject'],
                'minimum_per' => $value['minper'],
                'minimum_gpa' => $value['mingpa'],

            ]);
    return redirect()->back()->with('success','Succesfully Added');
}
//*************************Admission Guidelines******************************************************
public function admissionGuidelineView(Request $request){
//        dd($request);
        $guideine=DB::select("select
        GUIDELINES_SNO,
        GUIDELINES_NAME,
        GUIDELINES_URL,
        ICON_NAME
        from ADMISSION_GUIDELINES
        order by guidelines_sno");
//        dd($guideine);
        return view('academia.onlineadmission.online_admission_settings.admissions_guidelines',compact('guideine'));
}
public function addAdmiionGuide(Request $request){
//        dd($request);
        foreach ($request['student_detail'] as $key => $value){
        $admission_guidelines=AdmissionGuideline::updateOrCreate([
            'guidelines_sno' => $value['guidelines_sno'],
            'guidelines_name' => $value['guidelines_name'],
            'guidelines_url' => $value['guidelines_url'],
            'icon_name' => $value['icon_name'],

        ]);
        }
        return redirect()->back()->with('success','Successfully Added New Contact Details');
}

//*************************Admissions Office Contacts*****************************************************************
public function admissionOfficeContactsView(Request $request){
//        dd($request);
    $office_contacts=DB::select("select CAMPUS,ADDRESS,EMAIL,TELEPHONE,WHATSAPP
    from ADMISSION_INQUIRY_CONTACTS");
//    dd($office_contacts);
        return view('academia.onlineadmission.online_admission_settings.admissions_office_contacts',compact('office_contacts'));
}
public function admissionOfficeContactsStore(Request $request){
//        dd($request);
        foreach ($request['student_detail'] as $key => $value){
            $office_contacts=AdmissionInquiryContact::updateOrcreate([
                'address' => $value['address'],
                'campus' => $value['campus'],
                'email' => $value['email'],
                'telephone' => $value['telephone'],
                'whatsapp' => $value['whatsapp'],
            ]);
        }
        return redirect()->back()->with('success','Added Successfully Office Contacts');
}
//********************Test Dates And Timings***************************************************
public function testDatesTimesView(Request $request) {
//        dd($request);
    $project=DB::select("select project,project_id from projects
order by project_id");
//    dd($project);
    $faculty=DB::select("select faculty,faculty_id from faculties
order by faculty_id");
//    dd($faculty->);
    $query = DB::select("select ROWIDTOCHAR(ROWID) id,PROJECT_ID,FACULTY_ID,TEST_DATE,TEST_TIME,CAPACITY,
GROUPS_HRS_DIFF,PROGRAM_TYPE,TEST_VENUE,TEST_CENTER
from TEST_DATE_AND_TIMINGS
--where (project_id=1 or project_id is null)
--and   (faculty_id=1 or faculty_id is null)
order by project_id,faculty_id");
//    dd($query);
    $faculties=DB::select("select faculty_short_name,faculty_id
from faculties
where faculty_id in (Select distinct faculty_id from programs)
order by faculty_id");
//dd($faculties);
    return view('academia.onlineadmission.online_admission_settings.test_date_and_timings',compact('project','faculty','faculties','query'));
}
public function getTestAndTime(Request $request){
//        dd($request);
    $faculties=DB::select("select faculty_short_name,faculty_id
from faculties
where faculty_id in (Select distinct faculty_id from programs)
order by faculty_id");
    $project=DB::select("select project,project_id from projects
order by project_id");
//    dd($project);
    $faculty=DB::select("select faculty,faculty_id from faculties
order by faculty_id");
//    dd($faculty->);
    $query=DB::select("select PROJECT_ID,FACULTY_ID,TEST_DATE,TEST_TIME,CAPACITY,
GROUPS_HRS_DIFF,PROGRAM_TYPE,TEST_VENUE,TEST_CENTER
from TEST_DATE_AND_TIMINGS
where (project_id='".$request->project."' or '".$request->project."' is null)
and   (faculty_id='".$request->faculty."' or '".$request->faculty."' is null)
order by project_id,faculty_id");
//        dd($query);
    return view('academia.onlineadmission.online_admission_settings.test_date_and_timings',compact('project','faculty','faculties','query'));
}
public function storeTestAndTime(Request $request){
        //dd($request);
foreach ($request['student_detail'] as $key => $value) {

    if(!empty($value['rowid'])){

        $post = [
            'project_id' => $value['projects'],
            'faculty_id' => $value['faculty'],
            'test_date' => $value['test_date'],
            'test_time' => $value['test_time'],
            'test_venue' => $value['test_venue'],
            'test_center' => $value['test_center'],
            'capacity' => $value['capacity'],
            'groups_hrs_diff' => $value['groups_hrs_diff'],
            'program_type' => $value['program_type']
        ];

        DB::table('test_date_and_timings')
            ->where('rowid', $value['rowid'])
            ->update($post);

    } else {

        $posts = [
            'project_id' => $value['projects'],
            'faculty_id' => $value['faculty'],
            'test_date' => $value['test_date'],
            'test_time' => $value['test_time'],
            'test_venue' => $value['test_venue'],
            'test_center' => $value['test_center'],
            'capacity' => $value['capacity'],
            'groups_hrs_diff' => $value['groups_hrs_diff'],
            'program_type' => $value['program_type']
        ];

        DB::table('test_date_and_timings')
            ->insert($posts);
    }


}

        return redirect()->back()->with('success','Successfully Added Test Date And Timings');

}
    public function onlineAdmissionProgramView(Request $request){

//        dd($request);

        $faculty=DB::select("select faculty,faculty_id from faculties

        order by faculty_id");

        // dd($faculty);

        $project=Db::select("select project,project_id from projects

        order by project_id");

        $offer_type=DB::select("select offer_type,offer_type as offer_type_display

        from Admission_inquiry_Offer_type

        order by sno desc");

        $faculty=DB::select("select faculty,faculty_id from faculties

        order by faculty_id");
        $programs=[];

        $faculty_id="";

        $assigned_program=[];

        $project_id="";
        $offer_type1="";

        return view('academia.onlineadmission.online_admission_settings.online_admissions_programs',compact('project','faculty','offer_type','programs'

            ,'project_id','faculty_id','offer_type1','assigned_program'));



    }

    public function onlineAdmissionProgram(Request $request){

//        dd($request);

//    dd($request);

        $faculty_id=$request->faculty;
//        dd($faculty_id);
        $project_id=$request->project;
//        dd($project_id);
        $offer_type1=$request->offertype;
//        dd($offer_type1);
        $faculty=DB::select("select faculty,faculty_id from faculties

        order by faculty_id");
//dd($faculty);
        $project=Db::select("select project,project_id from projects

        order by project_id");
//dd($project);
        $offer_type=DB::select("select offer_type,offer_type as offer_type_display

        from Admission_inquiry_Offer_type

        order by sno desc");

//        dd($offer_type);



        $programs=DB::select("select  PROGRAM_SHORT_NAME || '-----' || program_name||' ('||duration_in_years||' Years)' as pogram,program_id

        from programs a

        where program_id not in (select program_id from admission_inquiry_programs

                                 where project_id='".$request->project."'

                                 and faculty_id='".$request->faculty."'

                              )

        and (faculty_id='".$request->faculty."' or program_id=94)

        and '".$request->faculty."' is not null

        order by program_name");

//    dd($programs);

        $assigned_program=DB::select("select  PROGRAM_SHORT_NAME || '-----' || program_name||' ('||duration_in_years||' Years)' as program_name,program_id

        from programs a

        where program_id in (select program_id from admission_inquiry_programs

                                 where project_id='".$request->project."'

                                 and faculty_id='".$request->faculty."'

                              )

        and (faculty_id='".$request->faculty."' or program_id=94)

        and '".$request->faculty."' is not null

        order by program_name");

        // dd($faculty_id,$project_id,$offer_type1);

        return view('academia.onlineadmission.online_admission_settings.online_admissions_programs',compact('project','faculty','offer_type','programs'

            ,'project_id','faculty_id','offer_type1','assigned_program'));

    }

    public function storeOnlineAdmissionProgram(Request $request){

//        dd($request);

        $faculty_id=$request->faculty_id;
//        dd($faculty_id);
        $project_id=$request->project_id;
//        dd($project_id);
        $offer_type1=$request->offer_type1;
        foreach ($request->doc as $docs) {

            $document = AdmissionInquiryProgram::create(

                [

                    'faculty_id' => $request->faculty_id,

                    'project_id' => $request->project_id,

                    'program_id' => $docs,

                    'offer_type' => $request->offer_type1



                ]

            );

        }
        $faculty=DB::select("select faculty,faculty_id from faculties

        order by faculty_id");
//dd($faculty);
        $project=Db::select("select project,project_id from projects

        order by project_id");
//dd($project);
        $offer_type=DB::select("select offer_type,offer_type as offer_type_display

        from Admission_inquiry_Offer_type

        order by sno desc");

//        dd($offer_type);



        $programs=DB::select("select  PROGRAM_SHORT_NAME || '-----' || program_name||' ('||duration_in_years||' Years)' as pogram,program_id

        from programs a

        where program_id not in (select program_id from admission_inquiry_programs

                                 where project_id='".$request->project_id."'

                                 and faculty_id='".$request->faculty_id."'

                              )

        and (faculty_id='".$request->faculty_id."' or program_id=94)

        and '".$request->faculty_id."' is not null

        order by program_name");
        $assigned_program=DB::select("select program_name||' ('||duration_in_years||' Years)'||'  '||offer_type as program_name,programs.program_id

        from programs,admission_inquiry_programs

        where programs.program_id=admission_inquiry_programs.program_id

        and admission_inquiry_programs.project_id='".$request->project_id."'

        and admission_inquiry_programs.faculty_id='".$request->faculty_id."'

        order by programs.program_name");
    //    dd($assigned_program);
//        return redirect()->back()->with('assigned_program',$assigned_program);

        return view('academia.onlineadmission.online_admission_settings.online_admissions_programs',compact('project','faculty','offer_type','programs'

            ,'project_id','faculty_id','offer_type1','assigned_program'));

    }
    public function deleteOnlineAdmissionProgram(Request $request){
//        dd($request);
        $faculty_id=$request->faculty_id;
//        dd($faculty_id);
        $project_id=$request->project_id;
//        dd($project_id);
        $offer_type1=$request->offer_type1;
        foreach ($request->doc as $docs) {

            $student = AdmissionInquiryProgram::where('program_id',$docs)->where('faculty_id',$faculty_id)->where('project_id',$project_id)->delete();

        }
        $faculty=DB::select("select faculty,faculty_id from faculties

        order by faculty_id");
//dd($faculty);
        $project=Db::select("select project,project_id from projects

        order by project_id");
//dd($project);
        $offer_type=DB::select("select offer_type,offer_type as offer_type_display

        from Admission_inquiry_Offer_type

        order by sno desc");

//        dd($offer_type);



        $programs=DB::select("select  PROGRAM_SHORT_NAME || '-----' || program_name||' ('||duration_in_years||' Years)' as pogram,program_id

        from programs a

        where program_id not in (select program_id from admission_inquiry_programs

                                 where project_id='".$request->project_id."'

                                 and faculty_id='".$request->faculty_id."'

                              )

        and (faculty_id='".$request->faculty_id."' or program_id=94)

        and '".$request->faculty_id."' is not null

        order by program_name");
        $assigned_program=DB::select("select program_name||' ('||duration_in_years||' Years)'||'  '||offer_type as program_name,programs.program_id

        from programs,admission_inquiry_programs

        where programs.program_id=admission_inquiry_programs.program_id

        and admission_inquiry_programs.project_id='".$request->project_id."'

        and admission_inquiry_programs.faculty_id='".$request->faculty_id."'

        order by programs.program_name");

//        return redirect()->back()->with('success','Deleted Successfully');

        return view('academia.onlineadmission.online_admission_settings.online_admissions_programs',compact('project','faculty','offer_type','programs'

            ,'project_id','faculty_id','offer_type1','assigned_program'));
    }


    public function onlineAdmissionProgramDelete(Request $request){
        $row_id = $request->input('row_id');

        DB::table('test_date_and_timings')->where('rowid', $row_id)->delete();

    }





}
