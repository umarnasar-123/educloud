<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrHoliDaysController extends Controller
{
    public function hrHolidaysList()
    {
        $holiday = DB::select("select  ROWIDTOCHAR(ROWID) id,holiday_for,holiday_date,project_id_1,project_id_3,project_id_4,
        project_id_5,project_id_6,project_id_7,project_id_8,project_id_9,project_id_10,male,female,fest,fms,fem,fl,fss_h,fop,fhms,admin_c_s,admin_i_c,
        admin_c_c,admin_n_c,admin_b_c,admin_hunnc,teaching,non_teaching
        from holiday order by holiday_date desc");
        //dd($holiday);
        return view("hr_holidays.hr_holidays_list")->with(['holiday' => $holiday]);
    }

    public function hrHolidaysAdd()
    {

        return view("hr_holidays.hr_holiday_add");
    }

    public function hrHolidaysAddPost(Request $request)
    {
        $input = $request->all();

        $holiday_for = $input['holiday_for'];
        $holiday_date = date('d/m/Y', strtotime($input['holiday_date']));

        if (isset($input['p1'])) {
            $p1 = $input['p1'];
        } else {

            $p1 = "";
        }
        if (isset($input['p3'])) {
            $p3 = $input['p3'];
        } else {

            $p3 = "";
        }
        if (isset($input['p4'])) {
            $p4 = $input['p4'];
        } else {

            $p4 = "";
        }
        if (isset($input['p5'])) {
            $p5 = $input['p5'];
        } else {

            $p5 = "";
        }
        if (isset($input['p6'])) {
            $p6 = $input['p6'];
        } else {

            $p6 = "";
        }
        if (isset($input['p7'])) {
            $p7 = $input['p7'];
        } else {

            $p7 = "";
        }
        if (isset($input['p8'])) {
            $p8 = $input['p8'];
        } else {

            $p8 = "";
        }
        if (isset($input['p9'])) {
            $p9 = $input['p9'];
        } else {

            $p9 = "";
        }
        if (isset($input['p10'])) {
            $p10 = $input['p10'];
        } else {

            $p10 = "";
        }
        if (isset($input['male'])) {
            $m = $input['male'];
        } else {

            $m = "";
        }
        if (isset($input['female'])) {
            $f = $input['female'];
        } else {

            $f = "";
        }
        if (isset($input['fest'])) {
            $fest = $input['fest'];
        } else {

            $fest = "";
        }
        if (isset($input['fms'])) {
            $fms = $input['fms'];
        } else {

            $fms = "";
        }
        if (isset($input['fem'])) {
            $fem = $input['fem'];
        } else {

            $fem = "";
        }
        if (isset($input['fop'])) {
            $fop = $input['fop'];
        } else {

            $fop = "";
        }
        if (isset($input['fhms'])) {
            $fhms = $input['fhms'];
        } else {

            $fhms = "";
        }
        if (isset($input['fss_h'])) {
            $fss_h = $input['fss_h'];
        } else {

            $fss_h = "";
        }
        if (isset($input['fl'])) {
            $fl = $input['fl'];
        } else {

            $fl = "";
        }
        if (isset($input['admin_c_s'])) {
            $admin_c_s = $input['admin_c_s'];
        } else {

            $admin_c_s = "";
        }
        if (isset($input['admin_i_c'])) {
            $admin_i_c = $input['admin_i_c'];
        } else {

            $admin_i_c = "";
        }
        if (isset($input['admin_c_c'])) {
            $admin_c_c = $input['admin_c_c'];
        } else {

            $admin_c_c = "";
        }
        if (isset($input['admin_n_c'])) {
            $admin_n_c = $input['admin_n_c'];
        } else {

            $admin_n_c = "";
        }
        if (isset($input['admin_b_c'])) {
            $admin_b_c = $input['admin_b_c'];
        } else {

            $admin_b_c = "";
        }
        if (isset($input['admin_hunnc'])) {
            $admin_hunnc = $input['admin_hunnc'];
        } else {

            $admin_hunnc = "";
        }
        if (isset($input['teaching'])) {
            $teaching = $input['teaching'];
        } else {

            $teaching = "";
        }
        if (isset($input['non_teaching'])) {
            $non_teaching = $input['non_teaching'];
        } else {

            $non_teaching = "";
        }

        $insert = DB::insert("insert into holiday (holiday_for,holiday_date,project_id_1,project_id_3,project_id_4,
            project_id_5,project_id_6,project_id_7,project_id_8,project_id_9,project_id_10,male,female,fest,fms,fem,fl,fss_h,fop,fhms,admin_c_s,admin_i_c,
            admin_c_c,admin_n_c,admin_b_c,admin_hunnc,teaching,non_teaching)
            values('" . $holiday_for . "',TO_DATE('" . $holiday_date . "','dd/mm/yyyy'),'" . $p1 . "','" . $p3 . "','" . $p4 . "','" . $p5 . "',
            '" . $p6 . "','" . $p7 . "','" . $p8 . "','" . $p9 . "','" . $p10 . "','" . $m . "','" . $f . "','" . $fest . "','" . $fms . "','" . $fem . "','" . $fl . "','" . $fss_h . "','" . $fop . "',
            '" . $fhms . "','" . $admin_c_s . "','" . $admin_i_c . "','" . $admin_c_c . "','" . $admin_n_c . "','" . $admin_b_c . "','" . $admin_hunnc . "','" . $teaching . "','" . $non_teaching . "')");
        return redirect('/hr/holidays/list');
    }

    public function hrHolidaysEdit(Request $request)
    {
        $input = $request->all();

        $holiday_edit = DB::select("select  ROWIDTOCHAR(ROWID) id,holiday_for,holiday_date,project_id_1,project_id_3,
        project_id_4,project_id_5,project_id_6,project_id_7,project_id_8,project_id_9,project_id_10,male,female,fest,fms,fem,fl,fss_h,fop,fhms,admin_c_s,admin_i_c,
        admin_c_c,admin_n_c,admin_b_c,admin_hunnc
        from holiday where ROWIDTOCHAR(ROWID)='" . $input['id'] . "'");
        //dd($holiday_edit);
        return view("hr_holidays.hr_holiday_edit")->with(['holiday_edit' => $holiday_edit[0]]);
    }

    public function hrHolidaysEditPost(Request $request)
    {
        $input = $request->all();
        $id = $input['id'];
        $holiday_date = date('Y-M-d', strtotime($input['holiday_date']));
        $holiday_for = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['holiday_for']));

        //dd($input);

        if (isset($input['p1'])) {
            $p1 = $input['p1'];
        } else {

            $p1 = "";
        }
        if (isset($input['p3'])) {
            $p3 = $input['p3'];
        } else {

            $p3 = "";
        }
        if (isset($input['p4'])) {
            $p4 = $input['p4'];
        } else {

            $p4 = "";
        }
        if (isset($input['p5'])) {
            $p5 = $input['p5'];
        } else {

            $p5 = "";
        }
        if (isset($input['p6'])) {
            $p6 = $input['p6'];
        } else {

            $p6 = "";
        }
        if (isset($input['p7'])) {
            $p7 = $input['p7'];
        } else {

            $p7 = "";
        }
        if (isset($input['p8'])) {
            $p8 = $input['p8'];
        } else {

            $p8 = "";
        }
        if (isset($input['p9'])) {
            $p9 = $input['p9'];
        } else {

            $p9 = "";
        }
        if (isset($input['p10'])) {
            $p10 = $input['p10'];
        } else {

            $p10 = "";
        }
        if (isset($input['male'])) {
            $m = $input['male'];
        } else {

            $m = "";
        }
        if (isset($input['female'])) {
            $f = $input['female'];
        } else {

            $f = "";
        }
        if (isset($input['fest'])) {
            $fest = $input['fest'];
        } else {

            $fest = "";
        }
        if (isset($input['fms'])) {
            $fms = $input['fms'];
        } else {

            $fms = "";
        }
        if (isset($input['fem'])) {
            $fem = $input['fem'];
        } else {

            $fem = "";
        }
        if (isset($input['fop'])) {
            $fop = $input['fop'];
        } else {

            $fop = "";
        }
        if (isset($input['fhms'])) {
            $fhms = $input['fhms'];
        } else {

            $fhms = "";
        }
        if (isset($input['fss_h'])) {
            $fss_h = $input['fss_h'];
        } else {

            $fss_h = "";
        }
        if (isset($input['fl'])) {
            $fl = $input['fl'];
        } else {

            $fl = "";
        }
        if (isset($input['admin_c_s'])) {
            $admin_c_s = $input['admin_c_s'];
        } else {

            $admin_c_s = "";
        }
        if (isset($input['admin_i_c'])) {
            $admin_i_c = $input['admin_i_c'];
        } else {

            $admin_i_c = "";
        }
        if (isset($input['admin_c_c'])) {
            $admin_c_c = $input['admin_c_c'];
        } else {

            $admin_c_c = "";
        }
        if (isset($input['admin_n_c'])) {
            $admin_n_c = $input['admin_n_c'];
        } else {

            $admin_n_c = "";
        }
        if (isset($input['admin_b_c'])) {
            $admin_b_c = $input['admin_b_c'];
        } else {

            $admin_b_c = "";
        }
        if (isset($input['admin_hunnc'])) {
            $admin_hunnc = $input['admin_hunnc'];
        } else {

            $admin_hunnc = "";
        }
        if (isset($input['teaching'])) {
            $teaching = $input['teaching'];
        } else {

            $teaching = "";
        }
        if (isset($input['non_teaching'])) {
            $non_teaching = $input['non_teaching'];
        } else {

            $non_teaching = "";
        }

        $holiday_update = DB::statement("update holiday set holiday_for='" . $holiday_for . "',
       holiday_date='" . $holiday_date . "',project_id_1='" . $p1 . "',project_id_3='" . $p3 . "',
        project_id_4='" . $p4 . "',project_id_5='" . $p5 . "',project_id_6='" . $p6 . "',
         project_id_7='" . $p7 . "',project_id_8='" . $p8 . "',project_id_9='" . $p9 . "',project_id_10='" . $p10 . "',male='" . $m . "',female='" . $f . "',
         fest='" . $fest . "', fms='" . $fms . "', fem='" . $fem . "',
         fl='" . $fl . "', fss_h='" . $fss_h . "', fop='" . $fop . "', fhms='" . $fhms . "',
          admin_c_s='" . $admin_c_s . "', admin_i_c='" . $admin_i_c . "', admin_c_c='" . $admin_c_c . "',
           admin_n_c='" . $admin_n_c . "',admin_b_c='" . $admin_b_c . "',admin_hunnc='" . $admin_hunnc . "',teaching='" . $teaching . "',non_teaching='" . $non_teaching . "' where ROWIDTOCHAR(ROWID) = '" . $id . "'");

        return redirect('/hr/holidays/list');
    }
}
