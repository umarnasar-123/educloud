<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Auth;
use Illuminate\Support\Facades\DB;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    // Rest omitted for brevity

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public static function userhaspermission($id)
    {
        // Permission Check
         //dd(Auth::user()->role_id);
        $new_acl = DB::select("select count(*) as v_found from employee_rights where page_no in ($id) and emp_id='" . Auth::user()->emp_id . "'");
        $new_acl_role = DB::select("select count(*) as v_found from aclon_role_rights where page_no in ($id) and role_id='" . Auth::user()->role_id . "'");
        $new_acl_admin = DB::select("select admin_user as v_admin_user  from employees where emp_id='" . Auth::user()->emp_id . "'");
        if ($new_acl_admin[0]->v_admin_user == 'Y' || $new_acl[0]->v_found >= 1 || $new_acl_role[0]->v_found >= 1) {
            $user_rights = true;
        } else {
            $user_rights = false;
        }

        return $user_rights;
        // Permission Check
    }

    public static function get_cms_old_ids_by_subgl($sub_gl_acc_code)
    {
        // GET SUB GL ACC OLD IDS
        $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl_acc_code)->first();
        if ($get_sub_gl_old_ids) {
            $old_gl_ids = [];
            for ($i = 1; $i <= 17; $i++) {
                $column_name = "old_gl_id" . $i;
                if ($get_sub_gl_old_ids->$column_name) {
                    $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                }
            }
        }
        if (!empty($old_gl_ids)) {
            $cms_old_ids = $old_gl_ids;
        } else {
            $cms_old_ids = "";
        }

        return $cms_old_ids;
        // Permission Check
    }


    public static function get_cms_old_ids_by_gl($gl_acc_code)
    {
        // GET SUB GL ACC OLD IDS
        $get_sub_gl_ids = DB::table('acc_sub_gl_accounts')->where('gl_acc', $gl_acc_code)->get();
        //   $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->whereIn('sub_gl_acc_code', $get_sub_gl_ids)->get();
        if ($get_sub_gl_ids) {
            $old_gl_ids = [];
            foreach ($get_sub_gl_ids as $key => $value) {
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($value->$column_name) {
                        $old_gl_ids[] = $value->$column_name;
                    }
                }
            }
        }
        if (!empty($old_gl_ids)) {
            $cms_old_ids = $old_gl_ids;
        } else {
            $cms_old_ids = "";
        }

        return $cms_old_ids;
        // Permission Check
    }

    public static function get_cms_old_ids_by_budget_group_acc($group_acc_code)
    {
        // GET SUB GL ACC OLD IDS
        $get_sub_gl_ids = DB::table('acc_sub_gl_accounts')->where('group_acc_budgeting', $group_acc_code)->get();
        //   $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->whereIn('sub_gl_acc_code', $get_sub_gl_ids)->get();
        if ($get_sub_gl_ids) {
            $old_gl_ids = [];
            foreach ($get_sub_gl_ids as $key => $value) {
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($value->$column_name) {
                        $old_gl_ids[] = $value->$column_name;
                    }
                }
            }
        }
        if (!empty($old_gl_ids)) {
            $cms_old_ids = $old_gl_ids;
        } else {
            $cms_old_ids = "";
        }

        return $cms_old_ids;
        // Permission Check
    }

    public static function get_financial_year_detail($code)
    {
        $get_financial_year = DB::table('acc_financial_year')->where('financial_year_code', $code)->first();
        if (!empty($get_financial_year)) {
            $financial_year = $get_financial_year->financial_year;
        } else {
            $financial_year = "";
        }

        return $financial_year;
    }



//    public function getGoogle2faSecretAttribute($value)
//    {
//        return decrypt($value);
//    }
//
//    public function setGoogle2faSecretAttribute($value)
//    {
//        $this->attributes['google2fa_secret'] = encrypt($value);
//    }

}
