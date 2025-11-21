<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloodGrpPost;
use App\Http\Requests\StoreCityPost;
use App\Http\Requests\StoreDesignationPost;
use App\Http\Requests\StoreProvincePost;
use App\Http\Requests\StoreQualificationPost;
use App\Http\Requests\StoreQualificationSubPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrSettingsController extends Controller
{

    public function designationList()
    {

        $designation = DB::select("select designation_id,designation,created_date,designation_type from emp_designation  order by designation");
        //dd($designation);
        return view("hr_settings.hr_designations.hr_list_designations")->with(['designation' => $designation]);
    }
    public function addDesignation()
    {

        $desig_id = DB::select("select max(designation_id) id from emp_designation ");
        //dd($desig_id);
        $id = $desig_id[0]->id + 1;
        //dd($id);
        return view("hr_settings.hr_designations.hr_add_designations")->with(['id' => $id]);
    }

    public function addDesignationPost(StoreDesignationPost $request)
    {

        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $id = $input['designation_id'];
        $created_at = date("Y-m-d h:i:s");

        $insert_desig = DB::insert("insert into emp_designation (DESIGNATION_ID,designation,designation_type,created_date,created_by)
                                    values('" . $id . "','" . $input['new_designation_name'] . "','" . $input['designation_type'] . "',TO_DATE('" . $created_at . "','YYYY-MM-DD HH24:MI:SS'),'" . $emp_id . "')");
        //dd($input);
        return redirect('/hr/settings/desig/list');
    }


    public function designationEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $edit_data = DB::select("select * from emp_designation where designation_id='" . $id . "'");
        //dd($edit_data);

        return view('hr_settings.hr_designations.hr_edit_designations')->with(['edit_data' => $edit_data[0]]);
    }

    public function designationUpdatePost(StoreDesignationPost $request)
    {
        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_at = date("Y-m-d h:i:s");
        // dd($input->new_designation_name);
        $desig_update = DB::statement("update emp_designation set DESIGNATION='" . $input['new_designation_name'] . "',DESIGNATION_TYPE='" . $input['designation_type'] . "',UPDATED_DATE=TO_DATE('" . $updated_at . "','YYYY-MM-DD HH24:MI:SS'),UPDATED_BY='" . $emp_id . "' where  designation_id='" . $input['designation_id'] . "' ");

        return redirect('/hr/settings/desig/list');
    }



    // QUALIFICATION
    public function qualificationList()
    {

        $emp_qualification = DB::select("select qualification_id,qualification,qualification_type,years_of_education,created_by,
       created_date,updated_by,updated_date,qualification_priority from EMP_QUALIFICATION order by qualification");
        //dd($emp_qualification);
        return view("hr_settings.hr_qualifications.hr_list_qualification")->with(['emp_qualification' => $emp_qualification]);
    }

    public function addQualification()
    {
        $qualification_id = DB::select("select max(qualification_id) id from emp_qualification ");
        $id = $qualification_id[0]->id + 1;
        //dd($id);
        return view("hr_settings.hr_qualifications.hr_add_qualification")->with(['id' => $id]);
    }

    public function addqualificationPost(StoreQualificationPost $request)
    {
        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        //dd($input);
        $insert_qualification = DB::insert("insert into EMP_QUALIFICATION (QUALIFICATION_ID,QUALIFICATION,QUALIFICATION_TYPE,
                               YEARS_OF_EDUCATION,QUALIFICATION_PRIORITY,CREATED_BY)VALUES ('" . $input['qualification_id'] . "',
                               '" . $input['qualification_name'] . "','" . $input['qualification_type'] . "','" . $input['years_of_edu'] . "',
                               '" . $input['qualification_priority'] . "','" . $emp_id . "')");
        //dd($emp_qualification);
        return redirect('/hr/settings/qualification/list');
    }

    public function qualificationEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $edit_data = DB::select("select * from emp_qualification where qualification_id='" . $id . "'");
        //dd($edit_data);

        return view('hr_settings.hr_qualifications.hr_edit_qualification')->with(['edit_data' => $edit_data[0]]);
    }

    public function updatequalificationPost(StoreQualificationPost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_at = date("Y-m-d h:i:s");

        $qualification_update = DB::statement("update emp_qualification set QUALIFICATION='" . $input['qualification_name'] . "',
        QUALIFICATION_TYPE='" . $input['qualification_type'] . "',YEARS_OF_EDUCATION='" . $input['years_of_edu'] . "',
        QUALIFICATION_PRIORITY='" . $input['qualification_priority'] . "',UPDATED_DATE=TO_DATE('" . $updated_at . "','YYYY-MM-DD HH24:MI:SS'),
        UPDATED_BY='" . $emp_id . "' where  qualification_id='" . $input['qualification_id'] . "' ");

        return redirect('/hr/settings/qualification/list');
    }





    // QUALIFICATION SUBJECT
    public function qualificationSubjectList()
    {

        $emp_qulification_subject = DB::select("select SUB_ID,SUB_NAME,CREATED_BY,CREATED_DATE,UPDATED_BY,UPDATED_DATE from EMP_QUALIFICATION_SUBJECT order by SUB_NAME");
        return view("hr_settings.hr_qualification_subject.hr_qualification_subject_list")->with(['emp_qulification_subject' => $emp_qulification_subject]);
    }
    public function qualificationSubjectAdd()
    {

        $qualification_sub_id = DB::select("select max(sub_id) id from EMP_QUALIFICATION_SUBJECT ");
        $id = $qualification_sub_id[0]->id + 1;
        //dd($id);
        return view("hr_settings.hr_qualification_subject.hr_add_qualification_subject")->with(['id' => $id]);
    }
    public function qualificationSubjectAddPost(StoreQualificationSubPost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $created_date = date("Y-m-d h:i:s");
        $insert_qualification_sub = DB::insert("insert into EMP_QUALIFICATION_SUBJECT (sub_id,sub_name,
                                       created_date,created_by) values ('" . $input['qualification_subject_id'] . "','" . $input['qualification_subject_name'] . "','" . $created_date . "','" . $emp_id . "') ");
        return redirect('/hr/settings/qualification/subject/list');
    }

    public function qualificationSubjectEdit(Request $request)
    {
        $input = $request->all();
        $emp_qulification_subject_update = DB::select("select SUB_ID,SUB_NAME,CREATED_BY,CREATED_DATE,UPDATED_BY,UPDATED_DATE from EMP_QUALIFICATION_SUBJECT where sub_id='" . base64_decode($input['id']) . "'");
        return view("hr_settings.hr_qualification_subject.hr_edit_qualification_subject")->with(['emp_qulification_subject_update' => $emp_qulification_subject_update[0]]);
    }
    public function qualificationSubjectUpdatePost(StoreQualificationSubPost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_date = date("Y-m-d h:i:s");
        $emp_qulification_subject_update_post = DB::statement("update EMP_QUALIFICATION_SUBJECT set
                                     sub_name='" . $input['qualification_subject_name'] . "',updated_by='" . $emp_id . "',updated_date='" . $updated_date . "' where sub_id='" . $input['qualification_subject_id'] . "'");
        return redirect('/hr/settings/qualification/subject/list');
    }



    // NATIONALITY
    public function nationalityList()
    {

        $nationality_list = DB::select("select nationality_id,nationality from nationality order by nationality");
        return view("hr_settings.hr_nationality.hr_nationality_list")->with(['nationality_list' => $nationality_list]);
    }
    public function nationalityAdd()
    {

        $nationality_id = DB::select("select max(nationality_id) id from nationality ");
        $id = $nationality_id[0]->id + 1;
        return view("hr_settings.hr_nationality.hr_add_nationality")->with(['id' => $id]);
    }
    public function nationalityAddPost(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $created_date = date("Y-m-d h:i:s");
        $insert_nationality = DB::insert("insert into nationality (nationality_id,nationality,created_at,created_by)
        values ('" . $input['nationality_id'] . "','" . $input['nationality_name'] . "','" . $created_date . "','" . $emp_id . "')");
        return redirect('hr-settings-list-nationality');
    }

    // PROVINCES
    public function provincesList()
    {

        $province_list = DB::select("select province_id,province from province order by province");
        //dd($province_list);
        return view("hr_settings.hr_provinces.hr_province_list")->with(['province_list' => $province_list]);
    }
    public function provincesAdd()
    {
        $province_id = DB::select("select max(province_id) id from province ");
        $id = $province_id[0]->id + 1;
        return view("hr_settings.hr_provinces.hr_add_province")->with(['id' => $id]);
    }

    public function provincesAddPost(StoreProvincePost $request)
    {
        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $insert_province = DB::insert("insert into province (province_id,province,CREATED_BY) values('" . $input['province_id'] . "','" . $input['province_name'] . "','" . $emp_id . "')");
        return redirect('/hr/settings/provinces/list');
    }
    public function provincesEdit(Request $request)
    {
        $input = $request->all();
        //dd($input['id']);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $edit_data = DB::select("select province_id,province from province where province_id='" . $input['id'] . "'");

        return view("hr_settings.hr_provinces.hr_edit_province")->with(['edit_data' => $edit_data[0]]);
    }

    public function updateProvincesPost(StoreProvincePost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_at = date("Y-m-d h:i:s");
        $province_update = DB::statement("update province set
         province='" . $input['province_name'] . "',UPDATED_AT=TO_DATE('" . $updated_at . "','YYYY-MM-DD HH24:MI:SS'),
        UPDATED_BY='" . $emp_id . "' where  province_id='" . $input['province_id'] . "' ");

        return redirect('/hr/settings/provinces/list');
    }



    // CITIES
    public function citiesList()
    {

        $city_list = DB::select("select city_id,city,pr.province from city ct,province pr where
                                                             ct.province_id=pr.province_id order by city");
        //dd($city_list);
        return view("hr_settings.hr_cities.hr_list_cities")->with(['city_list' => $city_list]);
    }

    public function citiesAdd()
    {

        $city_id = DB::select("select max(city_id) id from city ");
        $id = $city_id[0]->id + 1;
        $province_name = DB::select("select province_id,province from province order by province");
        //dd($city_list);
        return view("hr_settings.hr_cities.hr_add_city")->with(['id' => $id, 'province_nmae' => $province_name]);
    }

    public function citiesAddPost(StoreCityPost $request)
    {
        $input = $request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $created_at = date("Y-m-d h:i:s");
        $insert_city = DB::insert("insert into city (city_id,city,province_id,created_at,created_by)
        values ('" . $input['city_id'] . "','" . $input['city_name'] . "','" . $input['province_id'] . "',TO_DATE('" . $created_at . "','YYYY-MM-DD HH24:MI:SS'),'" . $emp_id . "')");
        return redirect('/hr/settings/cities/list');
    }
    public function citiesEdit(Request  $request)
    {
        $input = $request->all();
        $province_name = DB::select("select province_id,province from province order by province");
        $city_list = DB::select("select city_id,city,pr.province from city ct,province pr where
                                                             ct.province_id=pr.province_id order by city");
        $edit_data = DB::select(" select city_id,city,pr.province_id,pr.province from city ct,province pr where ct.province_id=pr.province_id and city_id='" . $input['id'] . "' order by city");

        return view("hr_settings.hr_cities.hr_edit_city")->with(['edit_data' => $edit_data[0], 'province_name' => $province_name]);
    }

    public  function updateCityPost(StoreCityPost $request)
    {

        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_at = date("Y-m-d h:i:s");
        //dd($input);
        $city_update = DB::statement("update city set city='" . $input['city_name'] . "',province_id='" . $input['province_id'] . "',updated_at='" . $updated_at . "',updated_by='" . $emp_id . "' where city_id='" . $input['city_id'] . "'");
        return redirect('/hr/settings/cities/list');
    }

    //BLOOD GROUP
    public  function bloodGroupList()
    {

        $blood_grp_list = DB::select("  select * from blood_groups");
        return view("hr_settings.hr_blood_groups.hr_list_blood_grp")->with(['blood_grp_list' => $blood_grp_list]);
    }
    public  function addBloodGrp()
    {

        $blood_id = DB::select("select max(blood_group_id) id from blood_groups ");
        $id = $blood_id[0]->id + 1;
        return view("hr_settings.hr_blood_groups.hr_add_blood_grp")->with(['id' => $id]);
    }

    public function addBloodGrpPost(StoreBloodGrpPost $request)
    {

        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $id = $input['blood_grp_id'];
        $blood_grp = strtoupper($input['blood_grp_name']);
        $created_at = date("Y-m-d h:i:s");

        $insert_blood = DB::insert("insert into blood_groups (BLOOD_GROUP_ID,BLOOD_GROUP,CREATED_AT,CREATED_BY)
                                    values('" . $id . "','" . $blood_grp . "',TO_DATE('" . $created_at . "','YYYY-MM-DD HH24:MI:SS'),'" . $emp_id . "')");
        return redirect('/hr/settings/blood/group/list');
    }

    public function bloodEdit(Request $request)
    {

        $input = $request->all();
        $id = $input['id'];
        $edit_data = DB::select("select * from blood_groups where blood_group_id='" . $id . "'");

        return view('hr_settings.hr_blood_groups.hr_edit_blood_grp')->with(['edit_data' => $edit_data[0]]);
    }

    public function bloodUpdatePost(StoreBloodGrpPost $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_at = date("Y-m-d h:i:s");

        $blood_update = DB::statement("update blood_groups set blood_group='" . $input['blood_grp_name'] . "',
                                            UPDATED_AT=TO_DATE('" . $updated_at . "','YYYY-MM-DD HH24:MI:SS'),UPDATED_BY='" . $emp_id . "'
                                            where  blood_group_id='" . $input['blood_grp_id'] . "' ");

        return redirect('/hr/settings/blood/group/list');
    }


}
