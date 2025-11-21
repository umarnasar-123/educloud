<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class AclONMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        $profile_acl_admin=DB::select("select admin_user as v_admin_user  from employees where emp_id='".Auth::user()->emp_id."'");
        // For Extra Routes
        $filter_page_no_for_extra_route=DB::table('all_rights')->where('extra_route',$request->route()->getName())->orwhere('extra_route2',$request->route()->getName())->orwhere('extra_route3',$request->route()->getName())->first();
        $filter_page_no_for_extra_route = fetchLowercaseResults($filter_page_no_for_extra_route);



        if (isset($filter_page_no_for_extra_route)) {
            $extra_route_acl=DB::table('employee_rights')->where(['page_no'=>$filter_page_no_for_extra_route->page_no,'emp_id'=>Auth::user()->emp_id])->count();
            $extra_route_acl_role=DB::table('aclon_role_rights')->where(['page_no'=>$filter_page_no_for_extra_route->page_no,'role_id'=>Auth::user()->role_id])->count();
            // dd($filter_page_no_for_extra_route);
            if ($profile_acl_admin[0]->v_admin_user=='Y' || $extra_route_acl >=1 || $extra_route_acl_role >=1) {
                return $next($request);
            }else {
                return response()->view('acl_old_new.access_denied');
            }
        }
        // For Extra Routes
//  $check1=DB::table('all_rights')->where('url',$request->route()->getName())->first();

        $check1 = DB::table('all_rights')
    ->where('url', $request->route()->getName())
    ->first();

if ($check1) {
    $check1 = collect((array) $check1)
        ->keyBy(fn($value, $key) => strtolower($key))
        ->all();
}

        // dd($check1);
        // Permission Check
       if (isset($check1)) {
        // $page_no=$check1->page_no;
        $page_no = is_array($check1)
    ? ($check1['page_no'] ?? null)
    : (optional($check1)->page_no);

        // dd($profile_acl,$page_no,Auth::user()->emp_id);
           $profile_acl=DB::select("select count(*) as v_found from employee_rights where page_no in (".$page_no.") and emp_id='".Auth::user()->emp_id."'");
           $profile_acl_role=DB::select("select count(*) as v_found from aclon_role_rights where page_no in ('$page_no') and role_id='".Auth::user()->role_id."'");
           if ($profile_acl_admin[0]->v_admin_user=='Y' || $profile_acl[0]->v_found>=1 || $profile_acl_role[0]->v_found>=1) {
               return $next($request);
            } else {
                return response()->view('acl_old_new.access_denied');
        }
       }

       return $next($request);

    //    else {
    //     return response()->view('acl_old_new.access_denied');
    //    }
        // Permission Check
        // return $next($request);
    }
}
